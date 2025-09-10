function calculateTotal() {
    let total = 0;
    const checkboxes = document.querySelectorAll('input[type="checkbox"][name="menus[]"]');
    checkboxes.forEach(checkbox => {
        if (checkbox.checked) {
            const menuId = checkbox.value;
            const quantityInput = document.getElementById('quantity_' + menuId);
            const price = parseFloat(quantityInput.getAttribute('data-price'));
            const quantity = parseInt(quantityInput.value) || 0;
            total += price * quantity;
        }
    });
    document.getElementById('total').textContent = 'Rp ' + total.toLocaleString('id-ID');
}

document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('input[type="checkbox"][name="menus[]"]');
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const quantityInput = document.getElementById('quantity_' + this.value);
            quantityInput.disabled = !this.checked;
            if (!this.checked) {
                quantityInput.value = 0;
            }
            calculateTotal();
        });
    });

    const quantityInputs = document.querySelectorAll('input[type="number"][name="quantities[]"]');
    quantityInputs.forEach(input => {
        input.addEventListener('input', calculateTotal);
    });
});
