function handlePlus() {
    const amountInput = document.getElementById('amount');
    let currentValue = parseInt(amountInput.value);
    if (currentValue < 10) {
        amountInput.value = currentValue + 1; 
    }
}
function handleMinus() {
    const amountInput = document.getElementById('amount');
    let currentValue = parseInt(amountInput.value);
    if (currentValue > 1) {
        amountInput.value = currentValue - 1;
    }
}
document.getElementById('amount').addEventListener('input', function(event) {
    let value = parseInt(event.target.value);
    if (isNaN(value) || value < 1) {
        event.target.value = 1;
    }
});
