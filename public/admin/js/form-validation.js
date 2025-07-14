document.getElementById('newPatientSesso').addEventListener('input', function(event) {
 event.preventDefault();
    if (this.value.length > 2) {
        this.value = this.value.slice(0, 2);
    }
});
