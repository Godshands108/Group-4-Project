document.addEventListener('DOMContentLoaded', function() {
    const tableTypeInputs = document.querySelectorAll('input[name="table-type"]');
    const tablesInput = document.getElementById('tables');
    const totalPriceElement = document.getElementById('total-price');
    const bookingForm = document.getElementById('booking-form');

    function updatePrice() {
        const tableType = document.querySelector('input[name="table-type"]:checked').value;
        const numTables = parseInt(tablesInput.value) || 1;
        const pricePerTable = tableType === 'premium' ? 100 : 10;
        const total = pricePerTable * numTables;
        totalPriceElement.textContent = total;
    }

    tableTypeInputs.forEach(input => {
        input.addEventListener('change', updatePrice);
    });

    tablesInput.addEventListener('input', updatePrice);

    bookingForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const date = document.getElementById('date').value;
        const time = document.getElementById('time').value;
        const guests = document.getElementById('guests').value;
        const tableType = document.querySelector('input[name="table-type"]:checked').value;
        const tables = tablesInput.value;
        const total = totalPriceElement.textContent;

        alert(`Booking Confirmed!\nDate: ${date}\nTime: ${time}\nGuests: ${guests}\nTable Type: ${tableType}\nTables: ${tables}\nTotal: $${total}`);
        // Here you could send to server or store locally
    });

    // Set minimum date to today
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('date').setAttribute('min', today);
});