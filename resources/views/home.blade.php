@extends('layouts.app')

@section('title', 'HairBook - Salon de coiffure')

@section('content')
<style>
  main { padding-top: 80px; }
  .font-playfair { font-family: 'Playfair Display', serif; }
  .font-poppins { font-family: 'Poppins', sans-serif; }
  .btn-gold { background: #C99743; transition: all 0.3s; }
  .btn-gold:hover { background: #D4A85A; transform: translateY(-2px); }
  .service-card {
    transition: transform 0.3s, box-shadow 0.3s;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
  }
  .service-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
  }
  .hero-gradient { background: linear-gradient(135deg, #050816, #0F172A); }
  .banner-gradient { background: linear-gradient(90deg, #050816, #0F172A); }
  .step-card {
    border-radius: 20px;
    transition: all 0.3s;
  }
  .step-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.1);
  }
</style>

<!-- Hero Section -->
<section class="hero-gradient text-white py-16 md:py-24">
  <div class="max-w-7xl mx-auto px-5 flex flex-col md:flex-row items-center gap-12">
    <div class="flex-1 text-center md:text-left">
      <span class="inline-block text-[#D4A85A] font-poppins text-sm uppercase tracking-wider mb-4 border-l-4 border-[#D4A85A] pl-3">La coiffure, un art maîtrisé</span>
      <h1 class="font-playfair text-4xl md:text-6xl lg:text-7xl font-bold leading-tight mb-6">
        Réservez votre<br>rendez-vous<br><span class="text-[#D4A85A]">en quelques clics</span>
      </h1>
      <a href="{{ route('booking.step1') }}" class="btn-gold inline-block text-white font-poppins font-semibold px-8 py-4 rounded-full shadow-lg transition">
        Réserver maintenant
      </a>
    </div>
    <div class="flex-1">
      <!-- Image locale du coiffeur -->
      <img src="{{ asset('images/services/image 1.jpg') }}" alt="Coiffeur professionnel" class="rounded-3xl shadow-2xl object-cover w-full h-96 md:h-[500px]">
    </div>
  </div>
</section>

<!-- Comment ça marche (4 étapes) -->
<section class="bg-white py-20">
  <div class="max-w-7xl mx-auto px-5">
    <div class="text-center mb-12">
      <h2 class="font-playfair text-3xl md:text-4xl font-bold text-[#0B1020]">Comment ça marche ?</h2>
      <p class="font-poppins text-gray-500 mt-2">Un processus simple en 4 étapes</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
      <div class="step-card bg-white p-6 text-center shadow-md border border-gray-100">
        <div class="text-5xl mb-4">📅</div>
        <h3 class="font-playfair text-xl font-bold mb-2">Choisissez votre service</h3>
        <p class="font-poppins text-gray-500">Coupe, couleur, brushing...</p>
      </div>
      <div class="step-card bg-white p-6 text-center shadow-md border border-gray-100">
        <div class="text-5xl mb-4">👨‍💼</div>
        <h3 class="font-playfair text-xl font-bold mb-2">Sélectionnez votre coiffeur</h3>
        <p class="font-poppins text-gray-500">Nos experts vous attendent</p>
      </div>
      <div class="step-card bg-white p-6 text-center shadow-md border border-gray-100">
        <div class="text-5xl mb-4">🕒</div>
        <h3 class="font-playfair text-xl font-bold mb-2">Choisissez date et heure</h3>
        <p class="font-poppins text-gray-500">Un créneau qui vous convient</p>
      </div>
      <div class="step-card bg-white p-6 text-center shadow-md border border-gray-100">
        <div class="text-5xl mb-4">✅</div>
        <h3 class="font-playfair text-xl font-bold mb-2">Confirmation instantanée</h3>
        <p class="font-poppins text-gray-500">Recevez votre QR code</p>
      </div>
    </div>
  </div>
</section>

<!-- Bannière intermédiaire -->
<section class="banner-gradient text-white py-16">
  <div class="max-w-7xl mx-auto px-5 flex flex-col md:flex-row justify-between items-center gap-8">
    <div class="text-center md:text-left">
      <h2 class="font-playfair text-3xl md:text-4xl font-bold">Prenez soin de vous,<br>nous nous occupons du reste</h2>
    </div>
    <div class="flex flex-wrap gap-6 text-sm font-poppins">
      <div class="flex items-center gap-2"><i class="bi bi-star-fill text-[#D4A85A]"></i> Coiffeurs professionnels</div>
      <div class="flex items-center gap-2"><i class="bi bi-droplet text-[#D4A85A]"></i> Produits de qualité</div>
      <div class="flex items-center gap-2"><i class="bi bi-lightning-charge-fill text-[#D4A85A]"></i> Service rapide & fiable</div>
    </div>
  </div>
</section>

<!-- Grille des services (aperçu sur la home) -->
<section class="bg-[#F8FAFC] py-20">
  <div class="max-w-7xl mx-auto px-5">
    <div class="text-center mb-12">
      <h2 class="font-playfair text-3xl md:text-4xl font-bold text-[#0B1020]">Nos services</h2>
      <p class="font-poppins text-gray-500 mt-2">Découvrez nos prestations de coiffure réalisées par nos professionnels.</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
      <!-- Service 1 : Coupe homme -->
      <div class="service-card bg-white">
        <img class="w-full h-56 object-cover" src="{{ asset('images/services/coupe-homme.jpg') }}" alt="Coupe homme">
        <div class="p-5">
          <div class="flex justify-between items-start">
            <h3 class="font-playfair text-xl font-bold">Coupe homme</h3>
            <span class="text-[#D4A85A] font-bold text-lg">25 DT</span>
          </div>
          <p class="font-poppins text-gray-500 text-sm mt-1"><i class="bi bi-clock"></i> 30 min</p>
          <a href="{{ route('booking.step1') }}?service_id=1" class="mt-4 block text-center bg-[#C99743] hover:bg-[#D4A85A] text-white font-semibold py-2 rounded-lg transition">Réserver</a>
        </div>
      </div>
      <!-- Service 2 : Coupe femme -->
      <div class="service-card bg-white">
        <img class="w-full h-56 object-cover" src="{{ asset('images/services/coupe-femme.jpg') }}" alt="Coupe femme">
        <div class="p-5">
          <div class="flex justify-between items-start">
            <h3 class="font-playfair text-xl font-bold">Coupe femme</h3>
            <span class="text-[#D4A85A] font-bold text-lg">35 DT</span>
          </div>
          <p class="font-poppins text-gray-500 text-sm mt-1"><i class="bi bi-clock"></i> 45 min</p>
          <a href="{{ route('booking.step1') }}?service_id=2" class="mt-4 block text-center bg-[#C99743] hover:bg-[#D4A85A] text-white font-semibold py-2 rounded-lg transition">Réserver</a>
        </div>
      </div>
      <!-- Service 3 : Brushing -->
      <div class="service-card bg-white">
        <img class="w-full h-56 object-cover" src="{{ asset('images/services/brushing.jpg') }}" alt="Brushing">
        <div class="p-5">
          <div class="flex justify-between items-start">
            <h3 class="font-playfair text-xl font-bold">Brushing</h3>
            <span class="text-[#D4A85A] font-bold text-lg">20 DT</span>
          </div>
          <p class="font-poppins text-gray-500 text-sm mt-1"><i class="bi bi-clock"></i> 30 min</p>
          <a href="{{ route('booking.step1') }}?service_id=3" class="mt-4 block text-center bg-[#C99743] hover:bg-[#D4A85A] text-white font-semibold py-2 rounded-lg transition">Réserver</a>
        </div>
      </div>
    </div>
    <div class="text-center mt-10">
      <a href="{{ route('services') }}" class="inline-block border border-[#D4A85A] text-[#D4A85A] hover:bg-[#D4A85A] hover:text-white font-poppins font-semibold px-8 py-3 rounded-full transition">Voir tous nos services</a>
    </div>
  </div>
</section>

<!-- Section finale -->
<section class="banner-gradient text-white py-20">
  <div class="max-w-7xl mx-auto px-5 flex flex-col md:flex-row justify-between items-center gap-8">
    <div class="text-center md:text-left">
      <h2 class="font-playfair text-3xl md:text-4xl font-bold">Prêt à sublimer votre style ?</h2>
      <a href="{{ route('booking.step1') }}" class="btn-gold inline-block mt-6 px-10 py-4 rounded-full text-white font-semibold transition">Réserver maintenant</a>
    </div>
    <div class="grid grid-cols-1 gap-3 text-sm font-poppins">
      <div class="flex items-center gap-2"><i class="bi bi-people-fill text-[#D4A85A]"></i> Experts passionnés</div>
      <div class="flex items-center gap-2"><i class="bi bi-gem text-[#D4A85A]"></i> Ambiance premium</div>
      <div class="flex items-center gap-2"><i class="bi bi-shield-check text-[#D4A85A]"></i> Satisfaction garantie</div>
    </div>
  </div>
</section>

<!-- Polices et icônes -->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
@endsection