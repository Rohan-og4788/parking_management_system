function calculateFine() {
    let entry = new Date(document.getElementById("entry").innerText);
    let exit = new Date(document.getElementById("exit").value);

    let diff = (exit - entry) / (1000 * 60 * 60); // hours

    let fine = 0;

    if (diff > 1) {
        fine = Math.ceil(diff - 1) * 20;
    }

    document.getElementById("fine").innerText = fine;
    document.getElementById("fine_input").value = fine;
}