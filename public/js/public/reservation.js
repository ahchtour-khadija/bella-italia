
    function adjustGuests(amount) {
        const input = document.getElementById('guests');
        let value = parseInt(input.value) || 2;
        value = Math.max(1, Math.min(20, value + amount));
        input.value = value;
    }
