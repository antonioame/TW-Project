import { showToast } from "../common_resources/javascript/alert";

let payBtn = document.getElementById("pay-btn");

payBtn.addEventListener("click", event => {
    payBtn.disabled = true;
    showToast("Ordine completato con successo", "success");
    setTimeout(() => { window.location.href = "../main_page/index.php"; }, 4000);
});