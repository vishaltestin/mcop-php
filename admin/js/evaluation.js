// Recalculate section total when inputs change
function calculateSectionTotal(sectionId) {
    const writeup = parseInt($(`.writeup-score[data-section="${sectionId}"]`).val()) || 0;
    const evidence = parseInt($(`.evidence-score[data-section="${sectionId}"]`).val()) || 0;

    const total = writeup + evidence;
    $(`.section-total[data-section="${sectionId}"]`).text(total);

    calculateGrandTotal();
}

// Calculate the grand total at bottom
function calculateGrandTotal() {
    let total = 0;

    $('.section-total').each(function () {
        total += parseInt($(this).text()) || 0;
    });

    $('#grandTotal').text(total);
    $('#scoreProgress').css('width', `${total}%`);
}

// Setup listeners on page load
$(document).ready(function () {

    $('.writeup-score, .evidence-score').on('input', function () {
        const min = parseInt($(this).attr('min'));
        const max = parseInt($(this).attr('max'));
        let value = parseInt($(this).val());

        // If entered value exceeds bounds, adjust it automatically
        if (!isNaN(value)) {
            if (value < min) {
                $(this).val(min);
                toastr.warning(`Minimum allowed score is ${min}`);
            }
            if (value > max) {
                $(this).val(max);
                toastr.warning(`Maximum allowed score is ${max}`);
            }
        } else {
            $(this).val(0); // Default to zero if invalid
        }

        const sectionId = $(this).data('section');
        calculateSectionTotal(sectionId);
    });

    calculateGrandTotal();
});
