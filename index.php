<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CyphCoin</title>
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Orbitron', sans-serif;
      background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
      color: white;
    }
    .neon-card {
      background-color: rgba(0, 0, 0, 0.3);
      border: 1px solid rgba(255, 255, 255, 0.05);
      box-shadow: 0 0 12px #8e2de2, 0 0 24px #4a00e0;
      border-radius: 1rem;
    }
    .glow-button {
      background: #8e2de2;
      transition: all 0.3s ease;
    }
    .glow-button:hover {
      background: #4a00e0;
      box-shadow: 0 0 12px #e100ff, 0 0 32px #8e2de2;
    }
  </style>
</head>
<body class="text-white">

<!-- Navbar -->
<nav class="fixed top-0 w-full z-50 bg-[#1a1a2e] border-b border-white/10 px-6 py-4 flex justify-between items-center">
  <p> Cyphcoin <img src="img/cyphcoinlogo.png" alt="CYPH Logo" class="h-10 w-auto rounded-md" /> </p>
  <ul class="flex space-x-6 text-sm">
    <li><a href="#about" class="hover:text-purple-300">Protocol</a></li>
    <li><a href="#features" class="hover:text-purple-300">Directives</a></li>
    <li><a href="#join" class="hover:text-purple-300">Engage</a></li>
  </ul>
</nav>

<!-- Hero Section -->
<section class="min-h-screen flex flex-col justify-center items-center px-4 text-center pt-28" data-aos="fade-up">
  <img src="img/cyphcoinlogo.png" alt="CYPH Logo" class="w-44 sm:w-56 mb-6 rounded-xl shadow-lg" />
  <h1 class="text-4xl sm:text-6xl font-extrabold mb-6 leading-tight text-purple-400">
    The Noetic Flux Protocol has <span class="text-yellow-400">found you.</span>
  </h1>
  <p class="max-w-xl text-white/70 mb-8">
    Creds are the currency of a dystopian future. The mission is simple:
    Resist the system by being a good citizen in our on-chain world.
  </p>
  <button id="connectBtn" class="glow-button text-white px-6 py-3 rounded-full font-semibold">Connect Wallet</button>
<p class="text-sm text-green-400 mt-2">
  ✅ Your Chronos-Gauntlet is secure. Connecting only lets the Protocol read your wallet address. <br/>
  ✋ No actions can be done without your approval in Phantom. We can't access your funds.
</p>
</section>

<!-- Phantom Warning -->
<div id="phantomWarning" class="text-sm text-yellow-200 text-center hidden">
  ⚠️ Phantom Wallet not detected. On mobile, please 
  <a href="https://phantom.app/ul/browse/cyphcoin.com" target="_blank" class="underline font-bold">open this site inside Phantom Wallet</a>.
</div>

<!-- About Section -->
<section id="about" class="py-20 px-6" data-aos="fade-right">
  <div class="max-w-3xl mx-auto text-center">
    <h2 class="text-3xl font-bold text-pink-400 mb-4">What is The Protocol?</h2>
    <p class="text-white/70">
      Creds (CYPH) are the currency of a bleak future. Through the Noetic Flux Protocol, Maxx Cypher seeks to give humanity a second chance 
      by rewarding acts of genuine connection and productivity--a stark contrast to the automated conformity of his time.
    </p>
  </div>
</section>

<!-- Features Grid -->
<section id="features" class="py-20 px-6" data-aos="fade-up">
  <div class="max-w-6xl mx-auto">
    <h2 class="text-3xl font-bold text-center mb-12 text-purple-300">Your Directives</h2>
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
      <div class="neon-card p-6" data-aos="zoom-in">
        <h3 class="text-xl font-semibold mb-2">Immutable Protocol</h3>
        <p class="text-white/70">No hidden controls. The code is sealed, the future is fixed.</p>
      </div>
      <div class="neon-card p-6" data-aos="zoom-in" data-aos-delay="100">
        <h3 class="text-xl font-semibold mb-2">Cognitive Output Rewards</h3>
        <p class="text-white/70">Your actions, creations, and connections are all worth something here.</p>
      </div>
      <div class="neon-card p-6" data-aos="zoom-in" data-aos-delay="200">
        <h3 class="text-xl font-semibold mb-2">A Chronicle of Creds</h3>
        <p class="text-white/70">Daily tasks and deeds create a unique history for your profile.</p>
      </div>
      <div class="neon-card p-6" data-aos="zoom-in" data-aos-delay="300">
        <h3 class="text-xl font-semibold mb-2">Community Consensus</h3>
        <p class="text-white/70">The network is built by operators, not overlords. No one is in charge.</p>
      </div>
      <div class="neon-card p-6" data-aos="zoom-in" data-aos-delay="400">
        <h3 class="text-xl font-semibold mb-2">Good Citizen Score</h3>
        <p class="text-white/70">Your reputation on-chain, powered by real-life actions and proof.</p>
      </div>
      <div class="neon-card p-6" data-aos="zoom-in" data-aos-delay="500">
        <h3 class="text-xl font-semibold mb-2">Bounty Protocol</h3>
        <p class="text-white/70">Operators with high scores can create and fund their own bounties.</p>
      </div>
    </div>
  </div>
</section>

<!-- Call to Action -->
<section id="join" class="py-20 text-center px-6" data-aos="fade-up">
  <h2 class="text-3xl font-bold text-pink-400 mb-4">Engage the Flux</h2>
  <p class="text-white/70 mb-8">The future is not a gift. It is a transmission. Intercept it now.</p>
  <button id="connectBtn2" class="glow-button text-white px-6 py-3 rounded-full font-semibold">Connect Wallet</button>
</section>

<!-- Footer -->
<footer class="py-8 px-6 text-center border-t border-white/10 text-sm text-white/50" data-aos="fade-in">
  © 2025 CYPH. All rights reserved.
</footer>

<!-- Phantom Detection + AOS -->
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>AOS.init();</script>

<!-- CONNECT.JS Logic Inline -->
<script>
  async function connectWallet() {
    try {
      const provider = window.phantom?.solana;
      if (!provider || !provider.isPhantom) {
        alert("Phantom Wallet not detected");
        return;
      }

      const resp = await provider.connect();
      const pubKey = resp.publicKey.toString();

      localStorage.setItem("cyph_wallet", pubKey);

      // Send to PHP session
      await fetch("set-session.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ wallet: pubKey }),
      });

      window.location.href = "dashboard.php";
    } catch (err) {
      console.error("Connection error:", err);
      alert("Failed to connect wallet");
    }
  }

  document.getElementById("connectBtn")?.addEventListener("click", connectWallet);
  document.getElementById("connectBtn2")?.addEventListener("click", connectWallet);

  // Phantom detection for mobile warning
  window.addEventListener("DOMContentLoaded", () => {
    const warning = document.getElementById("phantomWarning");
    if (/Mobi|Android|iPhone|iPad/i.test(navigator.userAgent) && !(window.solana && window.solana.isPhantom)) {
      warning.classList.remove("hidden");
    }
  });
</script>

</body>
</html>
