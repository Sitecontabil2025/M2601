(function () {

    const script = document.currentScript;
    const lgpdPage = script.getAttribute("data-lgpdpage") || "#";

    function setCookie(name, value, days) {
        let d = new Date();
        d.setTime(d.getTime() + (days * 24 * 60 * 60 * 1000));
        document.cookie = name + "=" + value + ";expires=" + d.toUTCString() + ";path=/";
    }

    function getCookie(name) {
        let cname = name + "=";
        let decoded = decodeURIComponent(document.cookie);
        let ca = decoded.split(';');
        for (let i = 0; i < ca.length; i++) {
            let c = ca[i].trim();
            if (c.indexOf(cname) == 0) {
                return c.substring(cname.length, c.length);
            }
        }
        return "";
    }

    function createBanner() {

        const banner = document.createElement("div");
        banner.id = "cookieBanner";

        banner.innerHTML = `
        <div class="position-fixed bottom-0 start-0 end-0 bg-dark text-white shadow-lg" style="z-index:1021;">
            <div class="container py-3">
                <div class="row align-items-center g-3">

                    <div class="col-lg-8">
                        <i class="fa-solid fa-cookie text-primary"></i> Utilizamos cookies para melhorar sua experiência.
                        <a href="${lgpdPage}" class="link-primary text-decoration-none">Veja nossas Políticas</a>.
                    </div>

                    <div class="col-lg-4 text-lg-end">

                        <button class="btn btn-outline-light btn-sm me-2" id="cookieReject">
                            Recusar
                        </button>

                        <button class="btn btn-primary btn-sm" id="cookieAccept">
                            Aceitar
                        </button>

                    </div>

                </div>
            </div>
        </div>
        `;

        document.body.appendChild(banner);

        document.getElementById("cookieAccept").onclick = function () {
            setCookie("cookieConsent", "accepted", 365);
            banner.remove();
        };

        document.getElementById("cookieReject").onclick = function () {
            setCookie("cookieConsent", "rejected", 365);
            banner.remove();
        };

    }

    document.addEventListener("DOMContentLoaded", function () {

        if (getCookie("cookieConsent") == "") {
            createBanner();
        }

    });

})();