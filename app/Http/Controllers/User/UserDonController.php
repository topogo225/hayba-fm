<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\StoreDonRequest;
use App\Models\Don;
use App\Services\CinetPay\DonService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class UserDonController extends Controller
{
    protected $donService;

    public function __construct(DonService $donService)
    {
        $this->donService = $donService;
    }

    public function index()
    {
        return view("user.dons.index");
    }

    /**
     * Traite le formulaire de don
     */
    public function store(StoreDonRequest $request)
    {
        try {
            $data = $request->validated();

            $don = Don::create([
                'nom' => $data['nom'],
                'prenom' => $data['prenom'],
                'email' => $data['email'],
                'telephone' => $data['telephone'],
                'nationalite' => $data['nationalite'] ?? null,
                'pays' => $data['pays'] ?? null,
                'ville' => $data['ville'] ?? null,
                'adresse' => $data['adresse'] ?? null,
                'code_postal' => $data['code_postal'] ?? null,
                'montant' => $data['montant'],
                'methode_paiement' => "all",
                'transaction_id' => Don::generateTransactionId(),
                'notify_url' => route('donation.notify'),
                'return_url' => route('donation.return'),
                'statut' => Don::STATUT_EN_ATTENTE,
            ]);

            $resultatPaiement = $this->donService->initierPaiement($don);

            if (isset($resultatPaiement['data']['payment_url'])) {
                return redirect($resultatPaiement['data']['payment_url']);
            }

            throw new \Exception("Impossible de générer le lien de paiement");

        } catch (\Exception $e) {
            Log::error('Erreur don', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()
                ->with('alert', [
                    'type' => 'error',
                    'message' => 'Erreur lors du traitement de votre don: ' . $e->getMessage()
                ])
                ->withInput();
        }
    }

    /**
     * Page de retour après paiement (l'utilisateur revient sur ton site)
     */
    public function paymentReturn(Request $request)
    {
        try {
            $transactionId = $request->get('transaction_id');
            
            if (!$transactionId) {
                return redirect()->route('user.dons')
                    ->with('alert', [
                        'type' => 'error',
                        'message' => 'Transaction non trouvée'
                    ]);
            }

            $don = Don::where('transaction_id', $transactionId)->firstOrFail();

            $infoPaiement = $this->donService->verifierPaiement($transactionId);
            
            $succes = $this->donService->mettreAJourStatut($don, $infoPaiement);

            if ($succes) {
                return view('user.dons.success', compact('don'));
            } else {
                return view('user.dons.error', compact('don'));
            }

        } catch (\Exception $e) {
            Log::error('Erreur retour paiement', [
                'message' => $e->getMessage()
            ]);

            return redirect()->route('user.dons')
                ->with('alert', [
                    'type' => 'error',
                    'message' => 'Erreur lors de la vérification du paiement'
                ]);
        }
    }

    /**
     * Notification de CinetPay (webhook)
     * CinetPay appelle cette URL pour nous informer du paiement
     */
    public function paymentNotify(Request $request)
    {
        try {
            $transactionId = $request->get('cpm_trans_id');
            
            if (!$transactionId) {
                Log::error('Notification sans transaction_id', $request->all());
                return response()->json(['status' => 'error'], 400);
            }

            $don = Don::where('transaction_id', $transactionId)->first();
            
            if (!$don) {
                Log::error('Don introuvable', ['transaction_id' => $transactionId]);
                return response()->json(['status' => 'error'], 404);
            }

            $infoPaiement = $this->donService->verifierPaiement($transactionId);
            
            $this->donService->mettreAJourStatut($don, $infoPaiement);

            Log::info('Notification traitée avec succès', [
                'don_id' => $don->id,
                'statut' => $don->statut
            ]);

            return response()->json(['status' => 'success'], 200);

        } catch (\Exception $e) {
            Log::error('Erreur notification', [
                'message' => $e->getMessage(),
                'data' => $request->all()
            ]);

            return response()->json(['status' => 'error'], 500);
        }
    }
}