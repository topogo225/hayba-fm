
class RadioBrowserPlayer {
    constructor() {
        this.currentStation = null;
        this.isPlaying = false;
        this.isLoading = false;
        this.audio = document.getElementById('audioPlayer');
        this.favorites = new Set();
        this.history = [];
        this.stations = [];
        this.allStations = [];
        this.currentOffset = 0;
        this.limit = 20;
        this.isSearchMode = false;
        this.lastSearchQuery = '';
        
        // API Radio Browser
        this.apiBase = 'https://de1.api.radio-browser.info/json';
        
        this.init();
    }

    async init() {
        this.setupEventListeners();
        this.setupMobileMenu();
        
        // Charger les filtres et les stations populaires au démarrage
        await this.loadInitialData();
    }

    async loadInitialData() {
        try {
            this.showLoading(true);
            
            // Charger en parallèle
            await Promise.all([
                this.loadFilters(),
                this.loadPopularStations()
            ]);
            
            this.showLoading(false);
        } catch (error) {
            console.error('Erreur lors du chargement initial:', error);
            this.showError('Erreur lors du chargement des données');
            this.showLoading(false);
        }
    }

    async loadFilters() {
        try {
            // Charger les pays, langues et tags populaires
            const [countries, languages, tags] = await Promise.all([
                this.fetchFromAPI('/countrycodes'),
                this.fetchFromAPI('/languages'),
                this.fetchFromAPI('/tags?limit=50&hidebroken=true')
            ]);

            this.populateFilter('countryFilter', countries, 'name', 'name');
            this.populateFilter('languageFilter', languages, 'name', 'name');
            this.populateFilter('tagFilter', tags, 'name', 'name');
        } catch (error) {
            console.error('Erreur lors du chargement des filtres:', error);
            // Fallback avec des options statiques si l'API échoue
            this.setupFallbackFilters();
        }
    }

    setupFallbackFilters() {
        // Pays populaires
        const popularCountries = [
            'France', 'Germany', 'United Kingdom', 'United States', 'Canada',
            'Italy', 'Spain', 'Netherlands', 'Belgium', 'Switzerland',
            'Austria', 'Poland', 'Sweden', 'Norway', 'Denmark'
        ];
        
        // Langues populaires
        const popularLanguages = [
            'french', 'english', 'german', 'spanish', 'italian',
            'dutch', 'portuguese', 'russian', 'arabic', 'chinese'
        ];
        
        // Genres populaires
        const popularGenres = [
            'pop', 'rock', 'jazz', 'classical', 'news', 'talk',
            'electronic', 'hip-hop', 'country', 'folk', 'reggae',
            'blues', 'dance', 'techno', 'house', 'ambient'
        ];

        this.populateFallbackFilter('countryFilter', popularCountries);
        this.populateFallbackFilter('languageFilter', popularLanguages);
        this.populateFallbackFilter('tagFilter', popularGenres);
    }

    populateFallbackFilter(selectId, items) {
        const select = document.getElementById(selectId);
        if (!select) return;

        items.forEach(item => {
            const option = document.createElement('option');
            option.value = item.toLowerCase();
            option.textContent = item;
            select.appendChild(option);
        });
    }

    populateFilter(selectId, data, valueField, textField) {
        const select = document.getElementById(selectId);
        if (!select || !data) return;

        // Nettoyer les options existantes (sauf la première)
        while (select.children.length > 1) {
            select.removeChild(select.lastChild);
        }

        // Trier et limiter les données
        const sortedData = data
            .filter(item => item[valueField] && item[valueField].trim())
            .sort((a, b) => a[textField].localeCompare(b[textField]))
            .slice(0, 100); // Limiter pour éviter les listes trop longues

        sortedData.forEach(item => {
            const option = document.createElement('option');
            option.value = item[valueField];
            option.textContent = item[textField];
            select.appendChild(option);
        });
    }

    async loadPopularStations() {
        try {
            this.isSearchMode = false;
            this.currentOffset = 0;
            
            // Essayer plusieurs endpoints pour trouver les stations populaires
            let stations = null;
            const endpoints = [
                '/stations/topvote?limit=' + this.limit + '&hidebroken=true',
                '/stations/topclick?limit=' + this.limit + '&hidebroken=true', 
                '/stations?limit=' + this.limit + '&hidebroken=true&order=votes&reverse=true',
                '/stations?limit=' + this.limit + '&hidebroken=true'
            ];

            for (const endpoint of endpoints) {
                try {
                    stations = await this.fetchFromAPI(endpoint);
                    if (stations && stations.length > 0) {
                        console.log(`Stations chargées via: ${endpoint}`);
                        break;
                    }
                } catch (err) {
                    console.log(`Endpoint ${endpoint} failed:`, err.message);
                    continue;
                }
            }

            // Si aucun endpoint ne marche, essayer une approche de base
            if (!stations || stations.length === 0) {
                try {
                    // Recherche générale avec des critères populaires
                    stations = await this.fetchFromAPI('/stations/search?limit=' + this.limit + '&hidebroken=true&order=votes&reverse=true');
                } catch (err) {
                    console.log('Fallback search failed:', err);
                    stations = [];
                }
            }
            
            this.allStations = stations || [];
            this.stations = [...this.allStations];
            this.renderStations();
            this.updateResultsInfo('Radios Populaires', this.stations.length);
            
            if (this.stations.length === 0) {
                this.showError('Aucune station trouvée. Vérifiez votre connexion internet.');
            }
        } catch (error) {
            console.error('Erreur lors du chargement des stations:', error);
            this.showError('Impossible de charger les stations. Tentative de chargement alternatif...');
            
            // Dernier recours : stations par défaut
            this.loadFallbackStations();
        }
    }

    loadFallbackStations() {
        // Quelques stations connues en dur comme fallback
        const fallbackStations = [
            {
                stationuuid: 'fallback-1',
                name: 'France Inter',
                url: 'https://icecast.radiofrance.fr/franceinter-midfi.mp3',
                country: 'France',
                tags: 'talk,news,french',
                bitrate: 128,
                votes: 1000,
                favicon: ''
            },
            {
                stationuuid: 'fallback-2',
                name: 'RTL',
                url: 'https://streaming.radio.rtl.fr/rtl-1-44-96',
                country: 'France',
                tags: 'talk,news,french',
                bitrate: 96,
                votes: 950,
                favicon: ''
            },
            {
                stationuuid: 'fallback-3',
                name: 'Europe 1',
                url: 'https://europe1.lmn.fm/europe1.mp3',
                country: 'France',
                tags: 'talk,news,french',
                bitrate: 128,
                votes: 900,
                favicon: ''
            },
            {
                stationuuid: 'fallback-4',
                name: 'RFI Monde',
                url: 'https://rfimonde64k.ice.infomaniak.ch/rfimonde-64.mp3',
                country: 'France',
                tags: 'world,news,french',
                bitrate: 64,
                votes: 850,
                favicon: ''
            }
        ];

        this.allStations = fallbackStations;
        this.stations = [...this.allStations];
        this.renderStations();
        this.updateResultsInfo('Radios de secours', this.stations.length);
        console.log('Stations de secours chargées');
    }

    async searchStations(query = '', filters = {}) {
        try {
            this.showLoading(true);
            this.isSearchMode = true;
            this.lastSearchQuery = query;
            this.currentOffset = 0;

            let url = '/stations/search?limit=' + this.limit + '&hidebroken=true';
            
            if (query.trim()) {
                url += '&name=' + encodeURIComponent(query);
            }
            
            if (filters.country) {
                url += '&country=' + encodeURIComponent(filters.country);
            }
            
            if (filters.language) {
                url += '&language=' + encodeURIComponent(filters.language);
            }
            
            if (filters.tag) {
                url += '&tag=' + encodeURIComponent(filters.tag);
            }
            
            if (filters.bitrate) {
                url += '&bitratemin=' + filters.bitrate;
            }

            const stations = await this.fetchFromAPI(url);
            
            this.allStations = stations || [];
            this.stations = [...this.allStations];
            this.renderStations();
            
            const title = query.trim() ? `Résultats pour "${query}"` : 'Résultats de recherche';
            this.updateResultsInfo(title, this.stations.length);
            
            this.showLoading(false);
        } catch (error) {
            console.error('Erreur lors de la recherche:', error);
            this.showError('Erreur lors de la recherche');
            this.showLoading(false);
        }
    }

    async loadMoreStations() {
        if (this.isLoading) return;

        try {
            this.showLoading(true);
            this.currentOffset += this.limit;

            let url;
            if (this.isSearchMode) {
                // Reconstruire l'URL de recherche avec offset
                url = '/stations/search?limit=' + this.limit + '&offset=' + this.currentOffset + '&hidebroken=true';
                if (this.lastSearchQuery.trim()) {
                    url += '&name=' + encodeURIComponent(this.lastSearchQuery);
                }
            } else {
                url = '/stations/byvotes?limit=' + this.limit + '&offset=' + this.currentOffset + '&hidebroken=true';
            }

            const newStations = await this.fetchFromAPI(url);
            
            if (newStations && newStations.length > 0) {
                this.allStations = [...this.allStations, ...newStations];
                this.stations = [...this.allStations];
                this.renderStations(true); // Append mode
                this.updateResultsInfo(null, this.stations.length);
            } else {
                // Plus de résultats
                document.getElementById('loadMoreBtn').style.display = 'none';
            }
            
            this.showLoading(false);
        } catch (error) {
            console.error('Erreur lors du chargement:', error);
            this.showLoading(false);
        }
    }

    async fetchFromAPI(endpoint) {
        const response = await fetch(this.apiBase + endpoint);
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
        }
        return await response.json();
    }

    setupEventListeners() {
        // Audio events
        this.audio.addEventListener('loadstart', () => {
            this.showLoading(true);
        });

        this.audio.addEventListener('canplay', () => {
            this.showLoading(false);
        });

        this.audio.addEventListener('play', () => {
            this.isPlaying = true;
            this.updatePlayButton();
        });

        this.audio.addEventListener('pause', () => {
            this.isPlaying = false;
            this.updatePlayButton();
        });

        this.audio.addEventListener('error', (e) => {
            this.showError('Impossible de charger le flux audio. Station peut-être hors ligne.');
            this.showLoading(false);
        });

        // Main play button
        document.getElementById('mainPlayBtn').addEventListener('click', () => {
            this.togglePlayPause();
        });

        // Volume control
        document.getElementById('volumeSlider').addEventListener('input', (e) => {
            this.setVolume(e.target.value);
        });

        // Search form
        document.getElementById('searchForm').addEventListener('submit', (e) => {
            e.preventDefault();
            this.performSearch();
        });

        // Filter changes
        ['countryFilter', 'languageFilter', 'tagFilter', 'bitrateFilter'].forEach(filterId => {
            document.getElementById(filterId).addEventListener('change', () => {
                this.performSearch();
            });
        });

        // Load more button
        document.getElementById('loadMoreBtn').addEventListener('click', () => {
            this.loadMoreStations();
        });

        // Set initial volume
        this.setVolume(70);
    }

    performSearch() {
        const query = document.getElementById('searchInput').value.trim();
        const filters = {
            country: document.getElementById('countryFilter').value,
            language: document.getElementById('languageFilter').value,
            tag: document.getElementById('tagFilter').value,
            bitrate: document.getElementById('bitrateFilter').value
        };

        if (query || Object.values(filters).some(v => v)) {
            this.searchStations(query, filters);
        } else {
            this.loadPopularStations();
        }
    }

    renderStations(append = false) {
        const grid = document.getElementById('stationsGrid');
        
        if (!append) {
            grid.innerHTML = '';
        }

        if (this.stations.length === 0) {
            document.getElementById('noResults').style.display = 'block';
            document.getElementById('loadMoreBtn').style.display = 'none';
            return;
        } else {
            document.getElementById('noResults').style.display = 'none';
            document.getElementById('loadMoreBtn').style.display = 'inline-flex';
        }

        this.stations.forEach(station => {
            const card = this.createStationCard(station);
            grid.appendChild(card);
        });
    }

    createStationCard(station) {
        const card = document.createElement('div');
        card.className = 'station-card';
        card.dataset.stationId = station.stationuuid;

        // Nettoyer et formater les données
        const name = station.name || 'Station inconnue';
        const country = station.country || 'Non spécifié';
        const tags = station.tags ? station.tags.split(',').slice(0, 3).join(', ') : 'Divers';
        const bitrate = station.bitrate || 0;
        const votes = station.votes || 0;
        const favicon = station.favicon;

        card.innerHTML = `
            <div class="card-header">
                <div class="card-artwork">
                    ${favicon ? 
                        `<img src="${favicon}" alt="Logo ${name}" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <i class="fas fa-radio" style="display: none;"></i>` :
                        `<i class="fas fa-radio"></i>`
                    }
                </div>
                <div class="card-info">
                    <h4 title="${name}">${this.truncateText(name, 25)}</h4>
                    <div class="card-genre">${this.truncateText(tags, 20)}</div>
                </div>
            </div>
            
            <div class="card-description">
                ${country} ${bitrate > 0 ? `• ${bitrate} kbps` : ''}
            </div>
            
            <div class="card-actions">
                <button class="card-play-btn" onclick="radioPlayer.playStation('${station.stationuuid}')">
                    <i class="fas fa-play"></i>
                </button>
                
                <div class="card-meta">
                    <div class="listeners-count">
                        <i class="fas fa-thumbs-up"></i>
                        <span>${votes}</span>
                    </div>
                    <div class="card-country">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>${country}</span>
                    </div>
                    <button class="btn btn-sm btn-outline-primary" onclick="radioPlayer.toggleFavorite('${station.stationuuid}')" title="Ajouter aux favoris">
                        <i class="fas fa-heart${this.favorites.has(station.stationuuid) ? '' : '-o'}"></i>
                    </button>
                </div>
            </div>
        `;

        return card;
    }

    async playStation(stationId) {
        const station = this.stations.find(s => s.stationuuid === stationId);
        if (!station) return;

        // Add to history
        this.addToHistory(station);

        // Update current station
        this.currentStation = station;
        this.updateCurrentPlayer(station);

        // Show player
        document.getElementById('currentPlayer').classList.add('active');

        // Update card states
        this.updateCardStates(stationId);

        try {
            this.showLoading(true);
            this.hideError();

            // Stop current playback
            this.audio.pause();
            this.audio.currentTime = 0;

            // Click count pour l'API
            await this.registerClick(stationId);

            // Load new stream
            this.audio.src = station.url_resolved || station.url;
            this.audio.load();

            // Play
            await this.audio.play();
            
        } catch (error) {
            console.error('Erreur lors de la lecture:', error);
            this.showError(`Impossible de lire ${station.name}. Le flux peut être temporairement indisponible.`);
            this.showLoading(false);
        }
    }

    async registerClick(stationId) {
        try {
            await fetch(`${this.apiBase}/url/${stationId}`);
        } catch (error) {
            console.log('Impossible d\'enregistrer le clic');
        }
    }

    togglePlayPause() {
        if (!this.currentStation && !this.audio.src) {
            this.showError('Veuillez d\'abord sélectionner une station');
            return;
        }

        if (this.isPlaying) {
            this.audio.pause();
        } else {
            this.audio.play().catch(error => {
                this.showError('Erreur lors de la lecture du flux audio');
            });
        }
    }


    updateCurrentPlayer(station) {
        const name = station.name || 'Station inconnue';
        const country = station.country || 'Non spécifié';
        const tags = station.tags || 'Divers';
        const bitrate = station.bitrate || 0;

        document.getElementById('playerTitle').textContent = name;
        document.getElementById('playerDescription').textContent = `Station de radio en direct depuis ${country}`;
        document.getElementById('playerGenre').textContent = tags.split(',')[0] || 'Divers';
        document.getElementById('playerCountry').textContent = country;
        document.getElementById('playerBitrate').textContent = bitrate > 0 ? `${bitrate} kbps` : 'Variable';
        
        const artwork = document.getElementById('playerArtwork');
        if (station.favicon) {
            artwork.innerHTML = `
                <img src="${station.favicon}" alt="Logo ${name}" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <i class="fas fa-radio" style="display: none;"></i>
                <div class="live-indicator">LIVE</div>
            `;
        } else {
            artwork.innerHTML = `
                <i class="fas fa-radio"></i>
                <div class="live-indicator">LIVE</div>
            `;
        }
    }

    updateCardStates(activeStationId) {
        document.querySelectorAll('.station-card').forEach(card => {
            if (card.dataset.stationId === activeStationId) {
                card.classList.add('playing');
            } else {
                card.classList.remove('playing');
            }
        });
    }

    updatePlayButton() {
        const btn = document.getElementById('mainPlayBtn');
        const icon = btn.querySelector('i');
        
        if (this.isPlaying) {
            icon.className = 'fas fa-pause';
        } else {
            icon.className = 'fas fa-play';
        }
    }

    showLoading(show) {
        const spinner = document.getElementById('loadingSpinner');
        const btn = document.getElementById('mainPlayBtn');
        
        if (show) {
            if (spinner) spinner.style.display = 'block';
            btn.classList.add('loading');
            this.isLoading = true;
        } else {
            if (spinner) spinner.style.display = 'none';
            btn.classList.remove('loading');
            this.isLoading = false;
        }
    }

    showError(message) {
        const errorElement = document.getElementById('errorMessage');
        const errorText = document.getElementById('errorText');
        
        errorText.textContent = message;
        errorElement.classList.add('show');
        
        // Hide after 5 seconds
        setTimeout(() => {
            this.hideError();
        }, 5000);
    }

    hideError() {
        document.getElementById('errorMessage').classList.remove('show');
    }

    setVolume(value) {
        this.audio.volume = value / 100;
    }

    toggleFavorite(stationId) {
        if (this.favorites.has(stationId)) {
            this.favorites.delete(stationId);
        } else {
            this.favorites.add(stationId);
        }
        
        // Update heart icon
        const heartIcon = document.querySelector(`[onclick*="${stationId}"] i`);
        if (heartIcon) {
            heartIcon.className = `fas fa-heart${this.favorites.has(stationId) ? '' : '-o'}`;
        }
        
        console.log('Favoris:', Array.from(this.favorites));
    }

    addToHistory(station) {
        // Remove if already exists
        this.history = this.history.filter(item => item.stationuuid !== station.stationuuid);
        
        // Add to beginning
        this.history.unshift({
            ...station,
            timestamp: new Date()
        });
        
        // Keep only last 50
        this.history = this.history.slice(0, 50);
        
        console.log('Historique:', this.history.length, 'éléments');
    }

    updateResultsInfo(title, count) {
        if (title) {
            document.getElementById('sectionTitle').textContent = title;
        }
        document.getElementById('resultsCount').textContent = `${count} stations`;
    }

    truncateText(text, maxLength) {
        return text.length > maxLength ? text.substring(0, maxLength) + '...' : text;
    }

    setupMobileMenu() {
        const sidebar = document.getElementById('sidebar');
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');

        // Toggle sidebar
        mobileMenuBtn?.addEventListener('click', (e) => {
            e.stopPropagation();
            sidebar.classList.toggle('show');
        });

        // Close sidebar when clicking outside
        document.addEventListener('click', (e) => {
            if (sidebar.classList.contains('show') && 
                !sidebar.contains(e.target) && 
                e.target !== mobileMenuBtn) {
                sidebar.classList.remove('show');
            }
        });

        // Close on scroll
        window.addEventListener('scroll', () => {
            if (sidebar.classList.contains('show')) {
                sidebar.classList.remove('show');
            }
        });
    }

    // Méthodes utilitaires
    getFavorites() {
        return Array.from(this.favorites);
    }

    getHistory() {
        return this.history;
    }

    exportData() {
        return {
            favorites: Array.from(this.favorites),
            history: this.history
        };
    }

    importData(data) {
        if (data.favorites) {
            this.favorites = new Set(data.favorites);
        }
        if (data.history) {
            this.history = data.history;
        }
    }
}

// Initialize radio player
let radioPlayer;

document.addEventListener('DOMContentLoaded', () => {
    radioPlayer = new RadioBrowserPlayer();
    
    console.log('Radio Browser Player initialisé');
});

// Fonctions utilitaires pour tests
function searchByCountry(country) {
    document.getElementById('countryFilter').value = country;
    radioPlayer.performSearch();
}

function searchByGenre(genre) {
    document.getElementById('tagFilter').value = genre;
    radioPlayer.performSearch();
}

function resetFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('countryFilter').value = '';
    document.getElementById('languageFilter').value = '';
    document.getElementById('tagFilter').value = '';
    document.getElementById('bitrateFilter').value = '';
    radioPlayer.loadPopularStations();
}

document.addEventListener('DOMContentLoaded', () => {
    radioPlayer = new RadioBrowserPlayer();
    console.log('Radio Browser Player initialisé');

    // Rendre accessible globalement
    window.radioPlayer = radioPlayer;
});

// Ouvrir / fermer avec bouton
mobileMenuBtn?.addEventListener('click', (e) => {
    e.stopPropagation(); // évite de fermer directement
    sidebar.classList.toggle('show');
});

// Fermer en cliquant n'importe où ailleurs
document.addEventListener('click', (e) => {
    if (sidebar.classList.contains('show') && !sidebar.contains(e.target) && e.target !== mobileMenuBtn) {
        sidebar.classList.remove('show');
    }
});

// Fermer au scroll
window.addEventListener('scroll', () => {
    if (sidebar.classList.contains('show')) {
        sidebar.classList.remove('show');
    }
});