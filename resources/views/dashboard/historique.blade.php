<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historique des Transactions - Hayba FM</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    {{-- @vite("resources/css/dashboard/historique.css") --}}

    <link rel="stylesheet" href="{{ asset('css/dashboard/historique.css') }}">
</head>
<body>
    
    <!-- Sidebar -->
    @include("dashboard.sidebar")

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navigation -->
        <div class="top-nav">
            <div class="d-flex align-items-center">
                <button class="mobile-menu-btn me-3" id="mobileMenuBtn">
                    <i class="fas fa-bars"></i>
                </button>
                <h1 class="page-title">
                    <i class="fas fa-exchange-alt"></i>
                    Historique des Transactions
                </h1>
            </div>

            @include("dashboard.link")

        </div>

        <!-- Dashboard Content -->
        <div class="dashboard-content">

            <!-- Transactions Table -->
            <div class="transactions-section fade-in">
                <div class="section-header">
                    <h3 class="section-title">
                        <i class="fas fa-list"></i>
                        Liste des Transactions
                    </h3>
                    <span class="badge bg-info text-white">{{ $transactionsCount }} résultats</span>
                </div>

                <div class="table-container">
                    <table class="table transactions-table">
                        <thead>
                            <tr>
                                <th>REF Transaction</th>
                                <th>Utilisateur</th>
                                <th>Type</th>
                                <th>Montant</th>
                                <th>Méthode</th>
                                <th>Statut</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody id="transactionsTableBody">
                            @forelse ($transactions as $transaction)
                                <tr>
                                    <td>
                                        <span class="transaction-id">{{ $transaction->reference }}</span>
                                    </td>
                                    <td>
                                        <div class="transaction-user">
                                            <div class="user-avatar">
                                                {{ strtoupper(substr($transaction->client->user->nom, 0, 1)) }}{{ strtoupper(substr($transaction->client->user->prenom, 0, 1)) }}
                                            </div>
                                            <div class="user-info">
                                                <div class="user-name">
                                                    {{ $transaction->client->user->nom . ' ' . $transaction->client->user->prenom }}
                                                </div>
                                                <div class="user-email">{{ $transaction->client->user->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="transaction-amount amount-positive">{{ $transaction->montant }} FCFA</div>
                                    </td>
                                    <td>
                                        <div class="transaction-method">
                                            <div class="method-icon method-orange">
                                                <i class="fas fa-mobile-alt"></i>
                                            </div>
                                            {{ $transaction->moyen_paiement }}
                                        </div>
                                    </td>
                                    <td>
                                        <span class="transaction-status status-completed">
                                            <i class="fas fa-check-circle"></i>
                                            {{ $transaction->statut }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="transaction-date">
                                            <div>{{ $transaction->date_validation->format("d/m/Y H:i:s") }}</div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="transaction-actions">
                                            <button 
                                                class="action-btn btn-view" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#transactionModal"
                                                data-transaction='@json($transaction)'>
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="action-btn btn-receipt">
                                                <i class="fas fa-receipt"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7">
                                        <div class="alert alert-danger">Aucune transaction trouvée</div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                <!-- Pagination -->
                <div class="pagination-section">
                    {{ $transactions->links() }}
                </div>

            </div>

        </div>

    </div>

    <div class="modal fade" id="transactionModal" tabindex="-1" aria-labelledby="transactionModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="transactionModalLabel">
                <i class="fas fa-info-circle me-2"></i> Détails de la transaction
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <ul class="list-group">
                <li class="list-group-item"><strong>Référence :</strong> <span id="modalReference"></span></li>
                <li class="list-group-item"><strong>Client :</strong> <span id="modalClient"></span></li>
                <li class="list-group-item"><strong>Email :</strong> <span id="modalEmail"></span></li>
                <li class="list-group-item"><strong>Montant :</strong> <span id="modalMontant"></span></li>
                <li class="list-group-item"><strong>Méthode de paiement :</strong> <span id="modalMethode"></span></li>
                <li class="list-group-item"><strong>Statut :</strong> <span id="modalStatut"></span></li>
                <li class="list-group-item"><strong>Date :</strong> <span id="modalDate"></span></li>
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
            </div>
        </div>
    </div>


    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    
    {{-- @vite("resources/js/dashboard/historique.js") --}}

    <script src="{{ asset("js/dashboard/historique.js") }}"></script>

</body>
</html>