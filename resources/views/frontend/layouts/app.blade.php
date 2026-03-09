<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="format-detection" content="telephone=no, date=no, email=no, address=no">

<title>@yield('title','Tattoo Studio')</title>

<script src="https://cdn.tailwindcss.com"></script>

<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Megrim&family=Dosis:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
  *, *::before, *::after {
    font-family: 'Dosis', sans-serif !important;
  }
  h1, h2, h3, h4, h5, h6 {      
    font-family: 'Megrim', cursive !important;
  }
</style>

</head> 

<body class="bg-[#e6e1d8] text-gray-700 font-sans">

<!-- NAVIGATION -->
<nav id="mainNav" class="fixed top-0 left-0 w-full z-50 py-[1.5rem] transition-all duration-300">
    <div class="max-w-[1600px] mx-auto flex items-center justify-between px-6 md:px-24 relative h-10 md:h-auto">

        <!-- Mobile Hamburger Button -->
        <button id="mobileMenuBtn" class="lg:hidden text-white flex items-center justify-center p-2 z-[60] relative focus:outline-none hover:opacity-80 transition-opacity">
            <svg id="hamburgerIcon" class="w-8 h-8 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="butt" stroke-linejoin="miter" stroke-width="2" d="M3 6h18M3 12h18M3 18h18"></path>
            </svg>
        </button>

        <div class="hidden lg:flex flex-1 items-center justify-end"
             style="gap: min(8vw, 130px); padding-right: min(10vw, 180px);">
            <a href="#hero" data-scroll-to="hero" class="nav-link text-[#e8e1d7] text-[15px] xl:text-[16px] tracking-wide transition-colors hover:text-white whitespace-nowrap">Home</a>
            <a href="#artists-intro" data-scroll-to="artists-intro" class="nav-link text-[#e8e1d7] text-[15px] xl:text-[16px] tracking-wide transition-colors hover:text-white whitespace-nowrap">Artists</a>
            <a href="#gallery" data-scroll-to="gallery" class="nav-link text-[#e8e1d7] text-[15px] xl:text-[16px] tracking-wide transition-colors hover:text-white whitespace-nowrap">Gallery</a>
        </div>

        <!-- Logo -->
        <a href="#hero" class="absolute left-1/2 -translate-x-1/2 top-1/2 -translate-y-1/2 lg:static lg:transform-none flex justify-center items-center transition-all duration-300 hover:opacity-80 z-[60]">
            <img id="navLogo" src="{{ asset('images/logo-header.png') }}" class="h-auto object-contain transition-all duration-300 w-[60px] md:w-[100px]" alt="Logo">
        </a>

        <div class="hidden lg:flex flex-1 items-center justify-start"
             style="gap: min(8vw, 130px); padding-left: min(10vw, 180px);">
            <a href="#services" data-scroll-to="services" class="nav-link text-[#e8e1d7] text-[15px] xl:text-[16px] tracking-wide transition-colors hover:text-white whitespace-nowrap">Services</a>
            <a href="#clinic" data-scroll-to="clinic" class="nav-link text-[#e8e1d7] text-[15px] xl:text-[16px] tracking-wide transition-colors hover:text-white whitespace-nowrap">Clinic</a>
        </div>

    </div>

    <!-- Mobile Menu Overlay -->
    <div id="mobileMenu" class="fixed top-0 left-0 w-full h-[100dvh] bg-black/60 backdrop-blur-xl z-[55] flex flex-col items-center justify-center opacity-0 pointer-events-none transition-opacity duration-500 lg:hidden">
        <div class="flex flex-col items-center justify-center gap-8 w-full mt-10">
            <a href="#hero" data-scroll-to="hero" class="mobile-nav-link text-[#e8e1d7] text-[1.4rem] tracking-[0.2em] font-medium hover:text-white transition-colors uppercase transform translate-y-8 opacity-0">Home</a>
            <a href="#artists-intro" data-scroll-to="artists-intro" class="mobile-nav-link text-[#e8e1d7] text-[1.4rem] tracking-[0.2em] font-medium hover:text-white transition-colors uppercase transform translate-y-8 opacity-0">Artists</a>
            <a href="#gallery" data-scroll-to="gallery" class="mobile-nav-link text-[#e8e1d7] text-[1.4rem] tracking-[0.2em] font-medium hover:text-white transition-colors uppercase transform translate-y-8 opacity-0">Gallery</a>
            <a href="#services" data-scroll-to="services" class="mobile-nav-link text-[#e8e1d7] text-[1.4rem] tracking-[0.2em] font-medium hover:text-white transition-colors uppercase transform translate-y-8 opacity-0">Services</a>
            <a href="#clinic" data-scroll-to="clinic" class="mobile-nav-link text-[#e8e1d7] text-[1.4rem] tracking-[0.2em] font-medium hover:text-white transition-colors uppercase transform translate-y-8 opacity-0">Clinic</a>
            
            <button id="closeMobileMenuBtn" class="mobile-nav-link transform translate-y-8 opacity-0 mt-8 border border-[#e8e1d7]/50 text-[#e8e1d7] tracking-[0.25em] text-[0.85rem] px-10 py-3 hover:bg-[#e8e1d7] hover:text-black transition-all duration-300 uppercase">
                Close
            </button>
        </div>
    </div>
</nav>

<!-- HOME -->
<div id="hero"></div>
<section
class="h-screen bg-cover bg-center flex items-center justify-center text-center text-white"
style="background-image:url('{{ asset('images/banner.jpg') }}')"
>

<div data-aos="fade-up" data-aos-duration="1200">

<h1 class="px-4 text-white drop-shadow-lg" data-aos="zoom-in" data-aos-delay="200" data-aos-duration="1000" style="font-size: clamp(2.5rem, 6.5vw, 5rem); letter-spacing: 0.25em; line-height: 1.2; font-weight: 400;">
We Turn Skin Into Art;
</h1>

</div>


</section>

<!-- ARTISTS INTRO-->
<section id="artists-intro" class="relative overflow-hidden">

    <div class="bg-[#7b7f59] py-[14px] text-center w-full">
        <a href="#" class="text-[11px] tracking-[0.55em] text-white uppercase font-bold hover:opacity-75 transition-opacity">
            BOOK NOW
        </a>
    </div>

 
    <div class="relative py-36 text-center overflow-hidden"
         style="background: linear-gradient(to bottom, #e8e1d7 0%, #d2cfc8 30%, #c0cbd4 65%, #aebdca 100%);">

  
        <svg class="absolute inset-0 w-full h-full pointer-events-none" xmlns="http://www.w3.org/2000/svg"
             style="opacity:0.18; mix-blend-mode: multiply;">   
            <filter id="grain">
                <feTurbulence type="fractalNoise" baseFrequency="0.72" numOctaves="4" stitchTiles="stitch"/>
                <feColorMatrix type="saturate" values="0"/>
            </filter>
            <rect width="100%" height="100%" filter="url(#grain)"/>
        </svg>

        <!-- 3. Hero text -->
        <div data-aos="fade-up" data-aos-duration="1000" class="relative z-10 max-w-4xl mx-auto px-6">

            <h2 class="font-light"
                style="color: #222; font-size: clamp(2.5rem, 5vw, 4rem); line-height: 0.9; letter-spacing: 0.05em;">
                ARTISTS;<br>
                MASTerPIeceS IN MOTION
            </h2>

           
            <p class="mt-5" style="font-size: 0.8rem; color: #333; letter-spacing: 0.05em;">
                Crafting Dreams into Stunning, Wearable Art.
            </p>

        </div>
    </div>


</section>

<!-- ARTISTS SECTION  -->
<section id="gallery" class="bg-[#2f4352] pt-20 pb-8" data-aos="fade-up" data-aos-duration="800">

<div class="max-w-6xl mx-auto px-8">

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
    <!-- Artist 1 -->
    <div class="bg-white overflow-hidden shadow-2xl relative group cursor-pointer" data-aos="zoom-in">
        <div class="w-[22%] md:w-[25%] bg-white/75 z-10 flex flex-col items-center justify-center border-r-[1px] border-[#e8e8e8] h-full absolute left-0 top-0 bottom-0 pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity duration-500">
            <div class="flex flex-col items-center justify-center gap-[0.1rem]" style="transform: rotate(-90deg); transform-origin: center; white-space: nowrap;">
                <span class="text-[#222222] opacity-[0.85] tracking-[0.15em] font-light text-[1.2rem] md:text-[1.35rem] uppercase" style="font-family: 'Megrim', cursive;">
                    ELARA QUIN
                </span>
                <span class="text-gray-600 tracking-[0.05em] text-[0.7rem] md:text-[0.75rem] font-light text-center w-full block ml-2" style="font-family: 'Dosis', sans-serif;">
                    Tattoo Artist
                </span>
            </div>
        </div>
        <img src="{{ asset('images/img-artist-1.png') }}" class="w-full h-full object-cover object-center block grayscale opacity-80 group-hover:grayscale-0 group-hover:opacity-100 group-hover:scale-105 transition-all duration-700 aspect-[3/4]">
    </div>
  
    <!-- Artist 2 -->
    <div class="bg-white overflow-hidden shadow-2xl relative group cursor-pointer" data-aos="zoom-in" data-aos-delay="100">
        <div class="w-[22%] md:w-[25%] bg-white/75 z-10 flex flex-col items-center justify-center border-r-[1px] border-[#e8e8e8] h-full absolute left-0 top-0 bottom-0 pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity duration-500">
            <div class="flex flex-col items-center justify-center gap-[0.1rem]" style="transform: rotate(-90deg); transform-origin: center; white-space: nowrap;">
                <span class="text-[#222222] opacity-[0.85] tracking-[0.15em] font-light text-[1.2rem] md:text-[1.35rem] uppercase" style="font-family: 'Megrim', cursive;">
                    SOLANA MERCURE
                </span>
                <span class="text-gray-600 tracking-[0.05em] text-[0.7rem] md:text-[0.75rem] font-light text-center w-full block ml-2" style="font-family: 'Dosis', sans-serif;">
                    Tattoo Artist
                </span>
            </div>
        </div>
        <img src="{{ asset('images/img-artist-2.png') }}" class="w-full h-full object-cover object-[40%_center] block grayscale opacity-80 group-hover:grayscale-0 group-hover:opacity-100 group-hover:scale-105 transition-all duration-700 aspect-[3/4]">
    </div>

    <!-- Artist 3 -->
    <div class="bg-white overflow-hidden shadow-2xl relative group cursor-pointer" data-aos="zoom-in" data-aos-delay="200">
        <div class="w-[22%] md:w-[25%] bg-white/75 z-10 flex flex-col items-center justify-center border-r-[1px] border-[#e8e8e8] h-full absolute left-0 top-0 bottom-0 pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity duration-500">
            <div class="flex flex-col items-center justify-center gap-[0.1rem]" style="transform: rotate(-90deg); transform-origin: center; white-space: nowrap;">
                <span class="text-[#222222] opacity-[0.85] tracking-[0.15em] font-light text-[1.2rem] md:text-[1.35rem] uppercase" style="font-family: 'Megrim', cursive;">
                    KIRA VALENTINE
                </span>
                <span class="text-gray-600 tracking-[0.05em] text-[0.7rem] md:text-[0.75rem] font-light text-center w-full block ml-2" style="font-family: 'Dosis', sans-serif;">
                    Tattoo Artist
                </span>
            </div>
        </div>
        <img src="{{ asset('images/img-artist-3.png') }}" class="w-full h-full object-cover object-center block grayscale opacity-80 group-hover:grayscale-0 group-hover:opacity-100 group-hover:scale-105 transition-all duration-700 aspect-[3/4]">
    </div>

    <!-- Artist 4 -->
    <div class="bg-white overflow-hidden shadow-2xl relative group cursor-pointer" data-aos="zoom-in">
        <div class="w-[22%] md:w-[25%] bg-white/75 z-10 flex flex-col items-center justify-center border-r-[1px] border-[#e8e8e8] h-full absolute left-0 top-0 bottom-0 pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity duration-500">
            <div class="flex flex-col items-center justify-center gap-[0.1rem]" style="transform: rotate(-90deg); transform-origin: center; white-space: nowrap;">
                <span class="text-[#222222] opacity-[0.85] tracking-[0.15em] font-light text-[1.2rem] md:text-[1.35rem] uppercase" style="font-family: 'Megrim', cursive;">
                    RIAN ASHE
                </span>
                <span class="text-gray-600 tracking-[0.05em] text-[0.7rem] md:text-[0.75rem] font-light text-center w-full block ml-2" style="font-family: 'Dosis', sans-serif;">
                    Tattoo Artist
                </span>
            </div>
        </div>
        <img src="{{ asset('images/img-artist-4.png') }}" class="w-full h-full object-cover object-center block grayscale opacity-80 group-hover:grayscale-0 group-hover:opacity-100 group-hover:scale-105 transition-all duration-700 aspect-[3/4]">
    </div>

    <!-- Artist 5 -->
    <div class="bg-white overflow-hidden shadow-2xl relative group cursor-pointer" data-aos="zoom-in" data-aos-delay="100">
        <div class="w-[22%] md:w-[25%] bg-white/75 z-10 flex flex-col items-center justify-center border-r-[1px] border-[#e8e8e8] h-full absolute left-0 top-0 bottom-0 pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity duration-500">
            <div class="flex flex-col items-center justify-center gap-[0.1rem]" style="transform: rotate(-90deg); transform-origin: center; white-space: nowrap;">
                <span class="text-[#222222] opacity-[0.85] tracking-[0.15em] font-light text-[1.2rem] md:text-[1.35rem] uppercase" style="font-family: 'Megrim', cursive;">
                    NYX SHADOW
                </span>
                <span class="text-gray-600 tracking-[0.05em] text-[0.7rem] md:text-[0.75rem] font-light text-center w-full block ml-2" style="font-family: 'Dosis', sans-serif;">
                    Tattoo Artist
                </span>
            </div>
        </div>
        <img src="{{ asset('images/img-artist-5.png') }}" class="w-full h-full object-cover object-center block grayscale opacity-80 group-hover:grayscale-0 group-hover:opacity-100 group-hover:scale-105 transition-all duration-700 aspect-[3/4]">
    </div>

    <!-- Artist 6 -->
    <div class="bg-white overflow-hidden shadow-2xl relative group cursor-pointer" data-aos="zoom-in" data-aos-delay="200">
        <div class="w-[22%] md:w-[25%] bg-white/75 z-10 flex flex-col items-center justify-center border-r-[1px] border-[#e8e8e8] h-full absolute left-0 top-0 bottom-0 pointer-events-none opacity-0 group-hover:opacity-100 transition-opacity duration-500">
            <div class="flex flex-col items-center justify-center gap-[0.1rem]" style="transform: rotate(-90deg); transform-origin: center; white-space: nowrap;">
                <span class="text-[#222222] opacity-[0.85] tracking-[0.15em] font-light text-[1.2rem] md:text-[1.35rem] uppercase" style="font-family: 'Megrim', cursive;">
                    ORION SKYE
                </span>
                <span class="text-gray-600 tracking-[0.05em] text-[0.7rem] md:text-[0.75rem] font-light text-center w-full block ml-2" style="font-family: 'Dosis', sans-serif;">
                    Tattoo Artist
                </span>
            </div>
        </div>
        <img src="{{ asset('images/img-artist-6.png') }}" class="w-full h-full object-cover object-center block grayscale opacity-80 group-hover:grayscale-0 group-hover:opacity-100 group-hover:scale-105 transition-all duration-700 aspect-[3/4]">
    </div>
</div>


</div>
<!-- INQUIRE BAR -->
<div class="bg-[#7b7f59] py-[14px] text-center w-full">
    <a href="#" class="text-[11px] tracking-[0.55em] text-white uppercase font-bold hover:opacity-75 transition-opacity">
        INQUIRE NOW
    </a>
</div>
</section>


<!-- SERVICES SECTION -->



<!-- OUR WORKS SECTION -->
<section id="our-works" class="relative pt-24 pb-16 overflow-hidden" style="background: linear-gradient(to bottom, #aec1d0 0%, #ede8e1 45%, #ede8e1 100%);">
    <div id="our-works-anchor"></div>
    <section id="services" class="bg-[#3d4e5c] py-20 text-center mt" data-aos="fade-up">

    <div class="max-w-4xl mx-auto px-6">

        <h2 class="text-[clamp(2rem,4vw,3rem)] md:text-5xl font-light tracking-[0.12em] text-white mb-3 uppercase" data-aos="fade-down" data-aos-duration="800" style="font-family: 'Megrim', cursive;">SERVICES;</h2>
        <p class="text-sm tracking-widest text-gray-300 mb-16" data-aos="fade-up" data-aos-delay="150">Harmonizing Art and Expression</p>

   
        <div class="flex flex-col md:flex-row items-center justify-center gap-6 md:gap-24">

            <button class="bg-transparent hover:bg-[#7b7f59] rounded-lg shadow-lg text-white text-[clamp(1.2rem,3vw,1.5rem)] tracking-[0.2em] font-light px-10 md:px-14 py-4 md:py-5 transition-all duration-300 cursor-pointer" data-aos="fade-right" data-aos-delay="250" data-aos-duration="700">
                Tattoos
            </button>

            <button class="bg-transparent hover:bg-[#7b7f59] rounded-lg shadow-lg text-white text-[clamp(1.2rem,3vw,1.5rem)] tracking-[0.2em] font-light px-10 md:px-14 py-4 md:py-5 transition-all duration-300 cursor-pointer" data-aos="fade-left" data-aos-delay="250" data-aos-duration="700">
                Aesthetics
            </button>

        </div>

    </div>

</section>

    <svg class="absolute inset-0 w-full h-full pointer-events-none" xmlns="http://www.w3.org/2000/svg"
         style="opacity:0.25; mix-blend-mode: multiply;">
        <filter id="grain-works">
            <feTurbulence type="fractalNoise" baseFrequency="0.75" numOctaves="4" stitchTiles="stitch"/>
            <feColorMatrix type="saturate" values="0"/>
        </filter>
        <rect width="100%" height="100%" filter="url(#grain-works)"/>
    </svg>

    <div id="clinic" class="relative z-10 max-w-[1400px] w-full mx-auto px-4 sm:px-6">
            
        <div class="text-center mb-12 md:mb-16 pt-8 mt-[5%]">
            <h2 class="text-[clamp(2.5rem,5vw,4.2rem)] font-light text-[#222222] mb-3 md:mb-5 tracking-[0.05em] uppercase" style="font-family: 'Megrim', cursive; line-height: 1;">OUr WOrKS;</h2>
            <p class="text-[clamp(0.7rem,2vw,0.85rem)] text-[#000000ff] tracking-wide font-light">
                Ink Your Memories, Wear Your Story.
            </p>
        </div>

        <!-- Gallery -->    
        <div class="flex flex-row items-center justify-center gap-0 md:gap-8 lg:gap-14 w-full relative">
            
            <!-- Left Image Wrapper (Desktop Only) -->
            <div class="hidden md:flex w-[24%] lg:w-[22%] flex-col items-center">
                <div class="w-full aspect-[3/4] overflow-hidden grayscale opacity-75 transition-all duration-500 hover:opacity-100 hover:grayscale-0" data-aos="fade-right" data-aos-duration="1000">
                    <img id="gallery-img-left" src="{{ asset('images/img-works-1.png') }}" class="w-full h-full object-cover object-center transition-all duration-500">
                </div>
                <!-- Left Arrow (Desktop) -->
                <button onclick="rotateGallery(-1)" class="mt-8 text-black opacity-60 hover:opacity-100 transition-opacity cursor-pointer z-30" data-aos="fade-up" data-aos-delay="200" aria-label="Previous">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" class="stroke-current" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="19" y1="12" x2="5" y2="12"></line>
                        <polyline points="12 19 5 12 12 5"></polyline>
                    </svg>
                </button>
            </div>

            <!-- Center Image Wrapper (Responsive Main Box) -->
            <div class="w-[95%] sm:w-[80%] md:w-[50%] aspect-[4/5] md:aspect-[1.1/1] overflow-hidden shadow-2xl relative z-20 md:scale-105 rounded-sm" data-aos="fade-up" data-aos-duration="1000">
                <img id="gallery-img-center" src="{{ asset('images/img-works-2.png') }}" class="w-full h-full object-cover object-center transition-all duration-500">
                
                <!-- Overlay Arrows for Mobile screens ONLY -->
                <button onclick="rotateGallery(-1)" class="md:hidden absolute left-2 top-1/2 -translate-y-1/2 bg-white/50 backdrop-blur-md p-2 rounded-full text-black opacity-80 hover:opacity-100 z-30 transition shadow-md" aria-label="Previous">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" class="stroke-current" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="19" y1="12" x2="5" y2="12"></line>
                        <polyline points="12 19 5 12 12 5"></polyline>
                    </svg>
                </button>
                <button onclick="rotateGallery(1)" class="md:hidden absolute right-2 top-1/2 -translate-y-1/2 bg-white/50 backdrop-blur-md p-2 rounded-full text-black opacity-80 hover:opacity-100 z-30 transition shadow-md" aria-label="Next">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" class="stroke-current" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </button>
            </div>

            <!-- Right Image Wrapper (Desktop Only) -->
            <div class="hidden md:flex w-[24%] lg:w-[22%] flex-col items-center">
                <div class="w-full aspect-[3/4] overflow-hidden grayscale opacity-75 transition-all duration-500 hover:opacity-100 hover:grayscale-0" data-aos="fade-left" data-aos-duration="1000">
                    <img id="gallery-img-right" src="{{ asset('images/img-works-3.png') }}" class="w-full h-full object-cover object-center transition-all duration-500">
                </div>
                <!-- Right Arrow (Desktop) -->
                <button onclick="rotateGallery(1)" class="mt-8 text-black opacity-60 hover:opacity-100 transition-opacity cursor-pointer z-30" data-aos="fade-up" data-aos-delay="200" aria-label="Next">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" class="stroke-current" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </button>
            </div>

        </div>

    </div>

</section>

<div class="bg-[#7b7f59] py-[16px] text-center w-full relative z-20" data-aos="fade-up" data-aos-once="true">
    <a href="#" class="text-[12px] tracking-[0.6em] text-white uppercase font-medium hover:opacity-75 transition-opacity">
        BOOK NOW
    </a>
</div>
<!-- FOOTER SECTION -->
<footer id="footer" class="relative pt-24 pb-8 overflow-hidden bg-[#354553] text-[#f2f2f2]">
    
    <!-- Grain Noise Background -->
    <svg class="absolute inset-0 w-full h-full pointer-events-none" xmlns="http://www.w3.org/2000/svg"
         style="opacity:0.25; mix-blend-mode: multiply;">
        <filter id="grain-footer">
            <feTurbulence type="fractalNoise" baseFrequency="0.8" numOctaves="4" stitchTiles="stitch"/>
            <feColorMatrix type="saturate" values="0"/>
        </filter>
        <rect width="100%" height="100%" filter="url(#grain-footer)"/>
    </svg>

    <div class="relative z-10 max-w-[1400px] w-full mx-auto px-6 lg:px-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-16 md:gap-8">
            
            <!-- COLUMN 1: LOCATION -->
            <div class="flex flex-col items-center text-center" data-aos="fade-up" data-aos-duration="1000">
                <h3 class="text-[clamp(1.8rem,3vw,2.4rem)] tracking-[0.15em] mb-4 text-white uppercase" style="font-family: 'Megrim', cursive;">LOCATION</h3>
                <p class="text-[0.8rem] lg:text-[0.85rem] tracking-widest font-light mb-8 opacity-80">Davao City, Philippines</p>
                <div class="w-full max-w-[280px] aspect-[4/3] bg-white p-[0.3rem] shadow-lg relative overflow-hidden group">
                    <iframe src="https://maps.google.com/maps?q=Davao%20City&t=&z=13&ie=UTF8&iwloc=&output=embed" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" class="opacity-90 transition-opacity duration-500 group-hover:opacity-100"></iframe>
                </div>
            </div>

            <!-- COLUMN 2: BRAND LOGO -->
            <div class="flex flex-col items-center text-center pt-2 md:pt-4" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="150">
                <div class="w-32 md:w-40 mb-5 flex items-center justify-center">
                    <img src="{{ asset('images/logo-header.png') }}" class="w-full object-contain opacity-90 drop-shadow-lg" alt="Ink Logo">
                </div>
                
                <h3 class="text-[clamp(2rem,3vw,2.5rem)] tracking-[0.2em] mb-2 text-white" style="font-family: 'Megrim', cursive;">INKGie</h3>
                <p class="text-[0.85rem] tracking-[0.1em] font-light opacity-80">Tattoo & Aesthetics</p>
            </div>

            <!-- COLUMN 3: INFO -->
            <div class="flex flex-col items-center text-center" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300">
                
                <!-- HOURS -->
                <h3 class="text-[clamp(1.8rem,3vw,2.4rem)] tracking-[0.15em] mb-4 text-white uppercase" style="font-family: 'Megrim', cursive;">HOURS</h3>
                <p class="text-[0.75rem] lg:text-[0.8rem] tracking-widest font-light mb-1 opacity-80">Mon - Sat : 10:00 AM - 8:00 PM</p>
                
                <!-- SOCIALS -->
                <h3 class="text-[clamp(1.8rem,3vw,2.4rem)] tracking-[0.15em] mt-10 mb-6 text-white uppercase" style="font-family: 'Megrim', cursive;">SOCIALS</h3>
                <div class="flex items-center justify-center gap-6 mb-10">
                    <a href="#" class="opacity-80 hover:opacity-100 hover:scale-110 transition-all duration-300">
                        <!-- Facebook -->
                        <svg class="w-[1.3rem] h-[1.3rem] fill-current text-white" viewBox="0 0 32 32"><path d="M19 6h5V0h-5c-3.86 0-7 3.14-7 7v3H8v6h4v16h6V16h5l1-6h-6V7c0-.542.458-1 1-1z"/></svg>
                    </a>
                    <a href="#" class="opacity-80 hover:opacity-100 hover:scale-110 transition-all duration-300">
                        <!-- Instagram -->
                        <svg class="w-[1.4rem] h-[1.4rem] fill-current text-white" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                    </a>
                    <a href="#" class="opacity-80 hover:opacity-100 hover:scale-110 transition-all duration-300">
                        <!-- TikTok -->
                        <svg class="w-[1.4rem] h-[1.4rem] fill-current text-white" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-5.2 1.74 2.89 2.89 0 012.31-4.64 2.93 2.93 0 01.88.13V9.4a6.84 6.84 0 00-1-.05A6.33 6.33 0 005 20.1a6.34 6.34 0 0010.86-4.43v-7a8.16 8.16 0 004.77 1.52v-3.4a4.85 4.85 0 01-1.04-.1z"/></svg>
                    </a>
                </div>

                <!-- CONTACT -->
                <h3 class="text-[clamp(1.8rem,3vw,2.4rem)] tracking-[0.15em] mb-4 text-white uppercase" style="font-family: 'Megrim', cursive;">CONTACT</h3>
                <a href="mailto:sample@gmail.com" class="block text-[0.75rem] lg:text-[0.8rem] tracking-widest font-light mb-1 opacity-80 text-white no-underline !text-[#f2f2f2] hover:opacity-100 transition-opacity">sample@gmail.com</a>
                <a href="tel:+639994928190" class="block text-[0.75rem] lg:text-[0.8rem] tracking-widest font-light opacity-80 text-white no-underline !text-[#f2f2f2] hover:opacity-100 transition-opacity">+63 999 492 8190</a>

            </div>

        </div>
    </div>

    <!-- Divider Bar / Copyright -->
    <div class="w-full border-t border-white/20 mt-16 pt-6 relative z-10 text-center px-4">
        <p class="text-[0.65rem] md:text-[0.75rem] font-light tracking-widest opacity-70">
            Copyright &copy; Tattoo Website. All Rights Reserved. Designed & Developed by R Web Solutions Corp.
        </p>
    </div>

</footer>



<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
AOS.init({
    duration: 900,
    once: false,
    offset: 80,
    easing: 'ease-out-cubic',
    mirror: true
});

//  Navbar scroll and  hover behaviour 
(function () {
    const nav = document.getElementById('mainNav');
    let isHovered = false;

    function applyNavStyle() {
        const scrolled = window.scrollY > 60;
        const logo     = document.getElementById('navLogo');
        const isMenuOpen = nav.classList.contains('mobile-menu-active');

        // Background color and blur apply on both scroll AND hover
        if ((scrolled || isHovered) && !isMenuOpen) {
            nav.style.backgroundColor = 'rgba(30, 40, 50, 0.90)';
            nav.style.backdropFilter  = 'blur(8px)';
        } else {
            nav.style.backgroundColor = 'transparent';
            nav.style.backdropFilter  = 'none';
        }

        // Padding and logo shrinking ONLY applies on scroll to prevent the rapid flicker bug on hover
        if (scrolled && !isMenuOpen) {
            nav.style.paddingTop      = '0.8rem';
            nav.style.paddingBottom   = '0.8rem';
            if (logo) logo.style.width = '60px';
        } else {
            nav.style.paddingTop      = '1.5rem';
            nav.style.paddingBottom   = '1.5rem';
            if (logo) logo.style.width = '85px';
        }
    }

    window.addEventListener('scroll', applyNavStyle);
    nav.addEventListener('mouseenter', function () { isHovered = true;  applyNavStyle(); });
    nav.addEventListener('mouseleave', function () { isHovered = false; applyNavStyle(); });
    applyNavStyle();


    function handleScrollTo(targetId) {
        const target = document.getElementById(targetId);
        if (target) {
            const offset = nav.offsetHeight;
            const top    = target.getBoundingClientRect().top + window.scrollY - offset;
            window.scrollTo({ top: top, behavior: 'smooth' });
        }
    }

    document.querySelectorAll('[data-scroll-to]').forEach(function (link) {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            const targetId = this.getAttribute('data-scroll-to');
            handleScrollTo(targetId);

            // open and close 
            if (isMobileMenuOpen) {
                toggleMobileMenu();
            }
        });
    });

    // Mobile Menu Logic
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const closeMobileMenuBtn = document.getElementById('closeMobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    const mobileLinks = document.querySelectorAll('.mobile-nav-link');
    let isMobileMenuOpen = false;

    function toggleMobileMenu() {
        isMobileMenuOpen = !isMobileMenuOpen;
        
        if (isMobileMenuOpen) {
            nav.classList.add('mobile-menu-active');
            applyNavStyle(); 
            mobileMenu.classList.remove('opacity-0', 'pointer-events-none');
            
           
            mobileLinks.forEach((link, idx) => {
                link.style.transition = `all 0.6s cubic-bezier(0.16, 1, 0.3, 1) ${0.1 + (idx * 0.08)}s`;
                link.style.transform = 'translateY(0)';
                link.style.opacity = '1';
            });
            
            document.body.style.overflow = 'hidden'; // Prevent background scroll
        } else {
            nav.classList.remove('mobile-menu-active');
            applyNavStyle(); 
            mobileMenu.classList.add('opacity-0', 'pointer-events-none');
            
            
            mobileLinks.forEach(link => {
                link.style.transition = 'none';
                link.style.transform = 'translateY(2rem)';
                link.style.opacity = '0';
            });
            
            document.body.style.overflow = ''; // Restore scroll
        }
    }

    if(mobileMenuBtn) {
        mobileMenuBtn.addEventListener('click', toggleMobileMenu);
    }
    if(closeMobileMenuBtn) {
        closeMobileMenuBtn.addEventListener('click', toggleMobileMenu);
    }

    // Gallery Carousel Rotation 
    const galleryImages = [
        "{{ asset('images/img-works-1.png') }}",
        "{{ asset('images/img-works-2.png') }}",
        "{{ asset('images/img-works-3.png') }}"
    ];
    let galleryIndex = 0;

    window.rotateGallery = function(direction) {
        galleryIndex = (galleryIndex + direction + galleryImages.length) % galleryImages.length;
        
        const leftIndex = galleryIndex;
        const centerIndex = (galleryIndex + 1) % galleryImages.length;
        const rightIndex = (galleryIndex + 2) % galleryImages.length;

        // fade transition
        const imgs = [
            document.getElementById('gallery-img-left'),
            document.getElementById('gallery-img-center'),
            document.getElementById('gallery-img-right')
        ];

        imgs.forEach(img => { img.style.opacity = '0.3'; });

        setTimeout(() => {
            document.getElementById('gallery-img-left').src = galleryImages[leftIndex];
            document.getElementById('gallery-img-center').src = galleryImages[centerIndex];
            document.getElementById('gallery-img-right').src = galleryImages[rightIndex];
            
            imgs.forEach(img => { img.style.opacity = '1'; });
        }, 150);
    };

})();
</script>

</body>
</html>
