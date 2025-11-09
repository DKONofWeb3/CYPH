// === connect.js ===
const connectBtns = document.querySelectorAll("#connecBtn, #connectBtn");
const walletAddress = document.getElementById("walletAddress");

async function connectPhantom() {
  if (window.solana && window.solana.isPhantom) {
    try {
      const response = await window.solana.connect();
      const pubKey = response.publicKey.toString();

      // Store in localStorage
      localStorage.setItem("cyph_wallet", pubKey);

      // Send to server to start PHP session
      await fetch("set-session.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ wallet: pubKey }),
      });

      // Redirect to dashboard
      window.location.href = "/dashboard.php";
    } catch (err) {
      console.error("Connection failed:", err);
    }
  } else {
    alert("Phantom Wallet not detected. Please install: https://phantom.app");
  }
}

// Auto-load wallet from localStorage
window.addEventListener("DOMContentLoaded", () => {
  const savedWallet = localStorage.getItem("cyph_wallet");
  if (savedWallet && walletAddress) {
    walletAddress.textContent = "Connected: " + savedWallet;
  }
});

connectBtns.forEach((btn) => {
  btn.addEventListener("click", connectPhantom);
});
