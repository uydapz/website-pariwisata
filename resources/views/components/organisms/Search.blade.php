<style>
    .suggestion-box {
        position: absolute;
        top: calc(100% + 2px);
        left: 0;
        right: 0;
        background: #fff;
        border: 1px solid #ddd;
        z-index: 10;
        list-style: none;
        margin: 0;
        padding: 0;
        max-height: 200px;
        overflow-y: auto;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        pointer-events: auto;
    }

    .suggestion-box li {
        padding: 10px 15px;
        cursor: pointer;
        pointer-events: auto;
    }


    .suggestion-box li:hover {
        background-color: #205781;
        color: #fff;
    }

    .domain_section {
        background: #F6F8D5;
        padding: 60px 0;
    }

    .domain_rate ul {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 14px;
        padding: 0;
        margin: 0;
        list-style: none;
    }

    .domain_rate ul li a {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #000;
        padding: 10px 18px;
        border-radius: 8px;
        font-size: 15px;
        color: #444;
        font-weight: 500;
        transition: 0.3s ease;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
        text-decoration: none;
    }

    .domain_rate ul li a:hover {
        background: #205781;
        color: #141414;
        transform: translateY(-2px);
    }

    .domain_rate ul li a span {
        color: #141414;
        font-weight: 600;
    }

    .domain_main form {
        max-width: 450px;
        margin: 0px auto 0;
        display: flex;
        border-radius: 20px;
        background: #f7f7f7;
        overflow: hidden;
        z-index: 1;
        position: relative;
        box-shadow: inset 0 0 0 1px #ddd;
    }

    .domain_main input[type="text"] {
        flex: 1;
        border: none;
        padding: 14px 20px;
        font-size: 15px;
        background: transparent;
        outline: none;
        color: #333;
    }

    .domain_main button {
        background-color: #98D2C0;
        position: relative;
        z-index: 2;
        color: #252525;
        border: none;
        padding: 0 24px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .domain_main button:hover {
        background-color: #205781;
        color: #fff;
    }

    @media (max-width: 768px) {
    .suggestion-box {
        position: absolute;
        top: calc(100% + 4px);
        left: 0;
        right: 0;
        z-index: 9999 !important;
        display: block !important;
    }

    .suggestion-box li {
        font-size: 16px;
        padding: 12px 18px;
    }
}

</style>

<div class="domain_section">
    <div class="container">
        <div class="domain_box">
            <div class="domain_main" style="position: relative;">
                <form id="ajaxSearchForm" autocomplete="off">
                    <input type="text" id="searchInput" name="search" placeholder="Cari destinasi impianmu...">
                    <button type="submit">🔍 Temukan</button>
                </form>
                <ul id="suggestionList" class="suggestion-box" style="display: none; color: #000;"></ul>
            </div>
            <div id="searchResults" class="row mt-4 p-3"></div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('ajaxSearchForm');
        const input = document.getElementById('searchInput');
        const suggestionBox = document.getElementById('suggestionList');
        const resultContainer = document.getElementById('searchResults');

        input.addEventListener('input', function() {
            const keyword = this.value;
            if (keyword.length === 0) {
                suggestionBox.style.display = 'none';
                return;
            }

            fetch(`/search-suggestions?query=${keyword}`)
                .then(res => res.json())
                .then(data => {
                    suggestionBox.innerHTML = '';
                    if (data.length) {
                        data.forEach(name => {
                            const li = document.createElement('li');
                            li.textContent = name;
                            li.addEventListener('click', () => {
                                input.value = name;
                                suggestionBox.style.display = 'none';
                            });
                            suggestionBox.appendChild(li);
                        });
                        suggestionBox.style.display = 'block';
                    } else {
                        suggestionBox.style.display = 'none';
                    }
                });
        });

        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const keyword = input.value;

            fetch(`/ajax-search?query=${keyword}`)
                .then(res => res.json())
                .then(data => {
                    resultContainer.innerHTML = '';
                    if (data.length) {
                        data.forEach(d => {
                            resultContainer.innerHTML += `
                            <div class="col-md-4 mb-3">
                                <div class="card shadow-sm h-100 border-0">
                                    <div class="card-body">
                                        <img src="/storage/${d.main_image}" class="img-fluid mb-2" alt="${d.name}">
                                        <h5 class="card-title">${d.name}</h5>
                                        <p class="card-text" style="color:#000;">Rp.${(d.price).toLocaleString('id-ID')}</p>
                                    </div>
                                </div>
                            </div>`;
                        });
                    } else {
                        resultContainer.innerHTML =
                            `<p class="text-center text-muted w-100">Tidak ada destinasi ditemukan.</p>`;
                    }
                });
        });

        document.addEventListener('click', function(e) {
            if (!e.target.closest('form')) {
                suggestionBox.style.display = 'none';
            }
        });
    });
</script>
