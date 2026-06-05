document.addEventListener('DOMContentLoaded', function() {
    if (typeof kaokakaoSearch === 'undefined') {
        return;
    }

    const searchForms = document.querySelectorAll('.search-form[data-search-context]');

    searchForms.forEach(function(searchForm) {
        initSearchAutocomplete(searchForm);
    });

    function initSearchAutocomplete(searchForm) {
        const searchInput = searchForm.querySelector('.search-input');
        const searchAutocomplete = searchForm.querySelector('.search-autocomplete');
        const searchResults = searchForm.querySelector('[data-search-results]');
        const searchLoading = searchForm.querySelector('[data-search-loading]');
        const searchEmpty = searchForm.querySelector('[data-search-empty]');
        const context = searchForm.getAttribute('data-search-context') || 'site';

        if (!searchInput || !searchAutocomplete || !searchResults || !searchLoading || !searchEmpty) {
            return;
        }

        let searchTimeout;
        let currentRequest = null;

        function performSearch(query) {
            if (currentRequest) {
                currentRequest.abort();
            }

            if (query.length < 2) {
                hideAutocomplete();
                return;
            }

            showLoading();

            const xhr = new XMLHttpRequest();
            currentRequest = xhr;

            xhr.open('POST', kaokakaoSearch.ajaxurl, true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded; charset=UTF-8');

            xhr.onload = function() {
                if (xhr.status === 200) {
                    try {
                        const response = JSON.parse(xhr.response);

                        if (response.success && response.data.results) {
                            displayResults(response.data.results);
                        } else {
                            showEmpty();
                        }
                    } catch (e) {
                        showEmpty();
                    }
                } else {
                    showEmpty();
                }
                currentRequest = null;
            };

            xhr.onerror = function() {
                showEmpty();
                currentRequest = null;
            };

            xhr.onabort = function() {
                currentRequest = null;
            };

            const data = 'action=kaokakao_search'
                + '&s=' + encodeURIComponent(query)
                + '&context=' + encodeURIComponent(context)
                + '&nonce=' + encodeURIComponent(kaokakaoSearch.nonce);

            xhr.send(data);
        }

        function displayResults(results) {
            hideLoading();
            hideEmpty();

            if (results.length === 0) {
                showEmpty();
                return;
            }

            searchResults.innerHTML = '';

            results.forEach(function(result) {
                const item = document.createElement('a');
                item.href = result.url;
                item.className = 'search-autocomplete__item';

                let html = '<div class="search-autocomplete__item-content">';

                if (result.thumbnail) {
                    html += '<div class="search-autocomplete__thumbnail">';
                    html += '<img src="' + escapeHtml(result.thumbnail) + '" alt="' + escapeHtml(result.title) + '">';
                    html += '</div>';
                }

                html += '<div class="search-autocomplete__text">';
                html += '<div class="search-autocomplete__header">';
                html += '<h3 class="search-autocomplete__title">' + escapeHtml(result.title) + '</h3>';

                if (result.type) {
                    html += '<span class="search-autocomplete__type">' + escapeHtml(result.type) + '</span>';
                }

                html += '</div>';

                if (result.excerpt) {
                    html += '<p class="search-autocomplete__excerpt">' + escapeHtml(result.excerpt) + '</p>';
                }

                html += '</div>';
                html += '</div>';

                item.innerHTML = html;
                searchResults.appendChild(item);
            });

            showAutocomplete();
        }

        function showEmpty() {
            hideLoading();
            searchEmpty.hidden = false;
            searchResults.innerHTML = '';
            showAutocomplete();
        }

        function hideEmpty() {
            searchEmpty.hidden = true;
        }

        function showLoading() {
            searchLoading.hidden = false;
            searchResults.innerHTML = '';
            hideEmpty();
            showAutocomplete();
        }

        function hideLoading() {
            searchLoading.hidden = true;
        }

        function showAutocomplete() {
            searchAutocomplete.hidden = false;
            searchForm.classList.add('is-autocomplete-open');
        }

        function hideAutocomplete() {
            searchAutocomplete.hidden = true;
            searchForm.classList.remove('is-autocomplete-open');
            searchResults.innerHTML = '';
            hideLoading();
            hideEmpty();
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        searchInput.addEventListener('input', function(e) {
            const query = e.target.value.trim();

            clearTimeout(searchTimeout);

            if (query.length >= 2) {
                searchTimeout = setTimeout(function() {
                    performSearch(query);
                }, 300);
            } else {
                hideAutocomplete();
            }
        });

        searchInput.addEventListener('focus', function(e) {
            const query = e.target.value.trim();
            if (query.length >= 2) {
                performSearch(query);
            }
        });

        document.addEventListener('click', function(e) {
            if (!searchForm.contains(e.target)) {
                hideAutocomplete();
            }
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && !searchAutocomplete.hidden) {
                hideAutocomplete();
                searchInput.blur();
            }
        });

        searchForm.addEventListener('submit', function(e) {
            const firstResult = searchResults.querySelector('.search-autocomplete__item');
            if (firstResult && !searchAutocomplete.hidden) {
                e.preventDefault();
                firstResult.click();
            }
        });
    }
});
