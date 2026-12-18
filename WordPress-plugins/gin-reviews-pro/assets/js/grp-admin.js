document.addEventListener('DOMContentLoaded', function () {
    const tabs = document.querySelectorAll('.grp-tab');
    const panels = document.querySelectorAll('.grp-tab-panel');

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            const target = tab.getAttribute('data-tab');
            tabs.forEach(function (t) { t.classList.remove('active'); });
            panels.forEach(function (p) { p.classList.remove('active'); });
            tab.classList.add('active');
            const panel = document.getElementById('grp-panel-' + target);
            if (panel) panel.classList.add('active');
        });
    });

    const themeCards = document.querySelectorAll('.grp-theme-card');
    themeCards.forEach(function (card) {
        const radio = card.querySelector('input[type="radio"]');
        if (radio) {
            radio.addEventListener('change', function () {
                themeCards.forEach(function (c) { c.classList.remove('selected'); });
                if (radio.checked) card.classList.add('selected');
            });
        }
    });

    const accentPicker = document.getElementById('grp-accent-picker');
    const accentHex = document.getElementById('grp-accent-hex');
    if (accentPicker && accentHex) {
        accentPicker.addEventListener('input', function () {
            accentHex.textContent = accentPicker.value;
        });
    }

    const radiusRange = document.getElementById('grp-radius-range');
    const radiusVal = document.getElementById('grp-radius-val');
    if (radiusRange && radiusVal) {
        radiusRange.addEventListener('input', function () {
            radiusVal.textContent = radiusRange.value;
        });
    }
});
