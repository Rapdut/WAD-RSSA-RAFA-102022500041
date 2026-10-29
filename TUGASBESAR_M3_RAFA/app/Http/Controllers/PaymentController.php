namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    // Menampilkan daftar data (Read)
    public function index()
    {
        $payments = Payment::all();
        return view('payment.index', compact('payments'));
    }

    // Menampilkan form tambah (Create View)
    public function create()
    {
        return view('payment.create');
    }

    // Menyimpan data ke database (Store)
    public function store(Request $request)
    {
        $request->validate([
            'nama_donatur' => 'required|string|max:255',
            'jumlah' => 'required|numeric',
            'metode_pembayaran' => 'required|string',
        ]);

        Payment::create([
            'nama_donatur' => $request->nama_donatur,
            'jumlah' => $request->jumlah,
            'metode_pembayaran' => $request->metode_pembayaran,
            'status' => 'Pending'
        ]);

        return redirect()->route('payments.index')->with('success', 'Data pembayaran berhasil ditambahkan.');
    }

    // Menghapus data (Delete)
    public function destroy($id)
    {
        $payment = Payment::findOrFail($id);
        $payment->delete();

        return redirect()->route('payments.index')->with('success', 'Data pembayaran berhasil dihapus.');
    }
}