<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Http;

class SaleController extends Controller
{
    public function create()
    {
        $products = Product::where('stock', '>', 0)->get();
        return view('sales.create', compact('products'));
    }

    public function index()
    {
        $sales = Sale::with('saleDetails.product')->orderBy('created_at', 'desc')->get();
        return view('sales.index', compact('sales'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        try {
            DB::beginTransaction();

            $product = Product::findOrFail($request->product_id);

            if ((int)$product->stock < (int)$request->quantity) {
                DB::rollBack();
                return back()->with('error', ' ¡No hay suficiente stock! Solo quedan ' . $product->stock . ' unidades.');
            }

            $sale = Sale::create([
                 'user_id' => Auth::id(), // Comentar si no hay login
                'invoice_code' => 'FAC-' . strtoupper(Str::random(10)),
                'total' => $product->price * $request->quantity,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
            ]);

            SaleDetail::create([
                'sale_id' => $sale->id,
                'product_id' => $product->id,
                'quantity' => $request->quantity,
                'price' => $product->price,
            ]);

            $product->decrement('stock', $request->quantity);

            DB::commit(); 

            // --- INICIO WHATSAPP ---
            $telefonoCliente = $request->input('whatsapp');

            if (!empty($telefonoCliente)) {
                $mensaje = "¡Hola! Gracias por tu compra en *Nexo Code / Logidex*. 📦\n\n";
                $mensaje .= "🧾 *Folio:* " . $sale->invoice_code . "\n";
                $mensaje .= "💰 *Total pagado:* $" . number_format($sale->total, 2) . "\n\n";
                $mensaje .= "Tu ticket en PDF te fue entregado en sucursal. ¡Vuelve pronto! ✨";

                try {
                    $token = env('WHATSAPP_TOKEN');
                    $phoneId = env('WHATSAPP_PHONE_ID');

                    $response = Http::withoutVerifying()->withToken($token)->post("https://graph.facebook.com/v19.0/{$phoneId}/messages", [
                        'messaging_product' => 'whatsapp',
                        'to' => $telefonoCliente,
                        'type' => 'text',
                        'text' => ['body' => $mensaje]
                    ]);

                    if (!$response->successful()) {
                        \Log::error('Error de Meta: ' . json_encode($response->json())); 
                    }
                } catch (\Exception $e) {
                    \Log::error('Error de conexión WhatsApp: ' . $e->getMessage());
                }
            }
            // --- FIN WHATSAPP ---

            return back()->with('success', '¡Venta realizada con éxito!')->with('last_sale_id', $sale->id);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Ocurrió un error inesperado: ' . $e->getMessage());
        }
    }

    public function downloadTicket($id)
    {
        $sale = Sale::with('saleDetails.product')->findOrFail($id);
        $pdf = Pdf::loadView('sales.ticket', compact('sale'));
        return $pdf->stream('Ticket-'.$sale->invoice_code.'.pdf');
    }
}