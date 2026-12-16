// ============================================================
// APP.JS — Helper Modal & UI untuk index.php + js/logical.js
// ============================================================
(function ($) {
    "use strict";

    function openVerificationModal(prefillName) {
        if (prefillName) {
            if ($("#user_name_input").length) $("#user_name_input").val(prefillName);
            if ($("#full_name").length) $("#full_name").val(prefillName);
            if ($("#nombre").length) $("#nombre").val(prefillName);
        }
        $("#telegramModal").addClass("active");
    }

    function closeVerificationModal() {
        $("#telegramModal").removeClass("active");
    }

    window.MossApp = {
        openModal: openVerificationModal,
        closeModal: closeVerificationModal
    };

    $(document).ready(function () {
        // Aktifkan / nonaktifkan tombol submit step 1 berdasarkan checkbox persetujuan
        $(document).on("change", "#agreeTerms", function () {
            var $form = $("#firstForm");
            var isSubmitting = $("#submit-loader").is(":visible");
            if (!isSubmitting) {
                $form.find("button[type='submit']").prop("disabled", !$(this).is(":checked"));
            }
        });

        // Tutup modal saat tekan Escape
        $(document).on("keydown", function (e) {
            if (e.key === "Escape") {
                closeVerificationModal();
            }
        });
    });
})(jQuery);