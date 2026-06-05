const logos = window.kaokakaoLogoScroll?.logos ?? [];
const track = document.getElementById('logo-track');

if (track && logos.length) {
    function createLogoItems() {
        return logos.map(url => `
        <div class="logo-item">
            <img src="${url}" alt="Логотип компании" />
        </div>
        `).join('');
    }

    track.innerHTML = createLogoItems() + createLogoItems();
}