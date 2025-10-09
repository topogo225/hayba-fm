<?php

namespace App\Services\CinetPay;

use App\Models\Don;
use Exception;

class DonService
{
    /**
     * Initialise le paiement d'un don via CinetPay
     * 
     * @param Don $don Le don à traiter
     * @return array Les données de paiement (avec le lien de paiement)
     */
    public function initierPaiement(Don $don)
    {
        try {
            // 1. Créer une instance de CinetPay avec les identifiants
            $cinetpay = new CinetPay(
                Marchand::getSiteId(),      // Ton site_id
                Marchand::getApiKey(),      // Ta clé API
                true                        // Vérifier SSL (true en production)
            );

            // 2. Préparer les données pour CinetPay
            $donneesApi = [
                // OBLIGATOIRES
                'transaction_id' => $don->transaction_id,
                'amount' => (int)$don->montant,  // Montant en FCFA (entier)
                'currency' => 'XOF',              // Devise (XOF = FCFA)
                'description' => "Don de {$don->prenom} {$don->nom}",
                
                // Informations client
                'customer_name' => $don->nom,
                'customer_surname' => $don->prenom,
                'customer_email' => $don->email,
                'customer_phone_number' => $don->telephone,
                
                // URLs de callback
                'notify_url' => $don->notify_url,  // CinetPay nous notifie ici
                'return_url' => $don->return_url,  // Où rediriger l'utilisateur
                
                // Méthode de paiement
                'channels' => 'ALL',
                
                // Métadonnées (infos supplémentaires)
                'metadata' => json_encode([
                    'don_id' => $don->id,
                    'nationalite' => $don->nationalite
                ]),
                
                // Données de facturation (vide si pas renseigné)
                'invoice_data' => []
            ];

            // dd([
            //     $don->adresse,
            //     $don->ville,
            //     $don->pays,
            //     $don->code_postal
            // ]);

            // 3. Si paiement par carte, ajouter les infos obligatoires
            if ($don->methode_paiement === 'card') {
                $donneesApi['customer_address'] = $don->adresse ?? 'Non renseigné';
                $donneesApi['customer_city'] = $don->ville ?? 'Non renseigné';
                $donneesApi['customer_country'] = $don->pays ?? 'CI';
                $donneesApi['customer_state'] = $don->pays ?? 'CI';
                $donneesApi['customer_zip_code'] = $don->code_postal ?? '00000';
            }

            // 4. Générer le lien de paiement
            $resultat = $cinetpay->generatePaymentLink($donneesApi);

            // 5. Sauvegarder le payment_token dans la base
            if (isset($resultat['data']['payment_token'])) {
                $don->update([
                    'payment_token' => $resultat['data']['payment_token']
                ]);
            }

            return $resultat;

        } catch (Exception $e) {
            // En cas d'erreur, on la remonte
            throw new Exception("Erreur CinetPay : " . $e->getMessage());
        }
    }

    /**
     * Détermine le canal de paiement selon la méthode choisie
    */
    // private function determinerCanal($methodePaiement)
    // {
    //     return match($methodePaiement) {
    //         'card' => 'CREDIT_CARD',      // Carte bancaire
    //         'mobile' => 'MOBILE_MONEY',   // Mobile Money
    //         default => 'ALL'              // Tous les moyens
    //     };
    // }

    /**
     * Vérifie le statut d'un paiement auprès de CinetPay
     * 
     * @param string $transactionId L'ID de transaction
     * @return array Les informations de paiement
    */
    public function verifierPaiement($transactionId)
    {
        try {
            $cinetpay = new CinetPay(
                Marchand::getSiteId(),
                Marchand::getApiKey(),
                true
            );

            // Appeler l'API de vérification
            $cinetpay->getPayStatus($transactionId, Marchand::getSiteId());

            // Retourner les informations structurées
            return [
                'code' => $cinetpay->chk_code,
                'message' => $cinetpay->chk_message,
                'amount' => $cinetpay->chk_amount,
                'currency' => $cinetpay->chk_currency,
                'payment_method' => $cinetpay->chk_payment_method,
                'payment_date' => $cinetpay->chk_payment_date,
                'operator_id' => $cinetpay->chk_operator_id,
                'metadata' => $cinetpay->chk_metadata,
            ];

        } catch (Exception $e) {
            throw new Exception("Erreur vérification : " . $e->getMessage());
        }
    }

    /**
     * Met à jour le statut du don après paiement
     */
    public function mettreAJourStatut(Don $don, array $infoPaiement)
    {
        // Code 00 = paiement réussi chez CinetPay
        if ($infoPaiement['code'] == '00') {
            $don->update([
                'statut' => Don::STATUT_PAYE,
                'cinetpay_transaction_id' => $infoPaiement['operator_id'] ?? null
            ]);
            return true;
        }

        // Sinon, la requête est marquée comme échoué
        $don->update([
            'statut' => Don::STATUT_ECHOUE
        ]);
        return false;
    }
}