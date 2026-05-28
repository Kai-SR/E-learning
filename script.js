/* =========================================================
   PERSONA 5 ROYAL E-LEARNING
   CLEAN JAVASCRIPT FILE
========================================================= */


/* =========================================================
   PAGE TRANSITION
========================================================= */
function navigateP5R(targetUrl) {

    const curtain = document.getElementById('transition-curtain');

    if (!curtain) {
        window.location.href = targetUrl;
        return;
    }

    curtain.classList.add('curtain-active');

    setTimeout(() => {
        window.location.href = targetUrl;
    }, 500);
}


/* =========================================================
   SOUND EFFECT PLACEHOLDER
========================================================= */
function playHoverSound() {
    console.log('SFX: Hover');
}

function playNavClick() {
    console.log('SFX: Navigation Click');
}


/* =========================================================
   MODAL SYSTEM
========================================================= */
function openModal(modalId) {

    const modal = document.getElementById(modalId);

    if (!modal) return;

    modal.style.display = 'flex';
}

function closeModal(modalId) {

    const modal = document.getElementById(modalId);

    if (!modal) return;

    modal.style.display = 'none';
}


/* =========================================================
   ALERT POPUP SYSTEM
========================================================= */
function closeP5RAlert(popupId) {

    const popup = document.getElementById(popupId);

    if (!popup) return;

    popup.style.display = 'none';

    window.history.replaceState(
        {},
        document.title,
        window.location.pathname
    );
}


/* =========================================================
   CLOSE MODAL WHEN CLICK OUTSIDE
========================================================= */
document.addEventListener('click', (event) => {

    const isOverlay = event.target.classList.contains(
        'p5r-modal-overlay'
    );

    if (isOverlay) {
        event.target.style.display = 'none';
    }
});


/* =========================================================
   INITIALIZE WEBSITE
========================================================= */
window.addEventListener('DOMContentLoaded', () => {

    initializePopupStatus();
    initializeHoverSounds();
    initializeFileInput();

});


/* =========================================================
   URL STATUS POPUP
========================================================= */
function initializePopupStatus() {

    const urlQuery = new URLSearchParams(window.location.search);

    const status = urlQuery.get('status');


    if (status === 'success') {

        const successPopup = document.getElementById(
            'popup-success'
        );

        if (successPopup) {
            successPopup.style.display = 'flex';
        }
    }


    if (status === 'failed') {

        const failedPopup = document.getElementById(
            'popup-failed'
        );

        if (failedPopup) {
            failedPopup.style.display = 'flex';
        }
    }
}


/* =========================================================
   HOVER SOUND LISTENER
========================================================= */
function initializeHoverSounds() {

    const interactiveElements = document.querySelectorAll(
        '.menu-stripe, .nav-link, .auth-box, .btn-phantom-submit'
    );


    interactiveElements.forEach((element) => {

        element.addEventListener(
            'mouseenter',
            playHoverSound
        );
    });
}


/* =========================================================
   FILE INPUT LABEL UPDATE
========================================================= */
function initializeFileInput() {

    const fileInput = document.getElementById('file-input');

    if (!fileInput) return;


    fileInput.addEventListener('change', function () {

        const fileLabel = document.querySelector(
            '.file-drop-zone label'
        );


        if (!fileLabel) return;


        if (this.files.length > 0) {

            fileLabel.textContent =
                '📄 ' + this.files[0].name;
        }
    });
}