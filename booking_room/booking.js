document.addEventListener('DOMContentLoaded', () => {
    const checkIn = document.getElementById('checkIn');
    const checkOut = document.getElementById('checkOut');

    const today = new Date().toISOString().split('T')[0];
    checkIn.min = today;

    if (checkIn) {
        checkIn.addEventListener('change', () => {
            checkOut.min = checkIn.value;
            if (checkOut.value && checkOut.value < checkIn.value) {
                checkOut.value = ''; // Reset if invalid
            }
        });
    }
});