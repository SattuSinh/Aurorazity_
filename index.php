<?php
include 'db/db.php';  // Connects to your "consult" database
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AuroraZity - Your Property, Our Priority</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        
        .gradient-bg {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%);
        }
        
        .glass-effect {
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(148, 163, 184, 0.1);
        }
        
        .card-hover {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            border: 1px solid rgba(148, 163, 184, 0.2);
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #334155 0%, #475569 100%);
            transform: translateY(-1px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        }
        
        .btn-secondary {
            background: transparent;
            border: 2px solid rgba(148, 163, 184, 0.3);
            transition: all 0.3s ease;
        }
        
        .btn-secondary:hover {
            background: rgba(148, 163, 184, 0.1);
            border-color: rgba(148, 163, 184, 0.5);
            transform: translateY(-1px);
        }
        
        .input-field {
            background: rgba(15, 23, 42, 0.5);
            border: 1px solid rgba(148, 163, 184, 0.2);
            transition: all 0.3s ease;
        }
        
        .input-field:focus {
            background: rgba(15, 23, 42, 0.8);
            border-color: rgba(148, 163, 184, 0.5);
            box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.1);
        }
        
        .hero-gradient {
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.95) 0%, rgba(30, 41, 59, 0.9) 50%, rgba(51, 65, 85, 0.85) 100%);
        }
        
        .text-glow {
            text-shadow: 0 0 20px rgba(148, 163, 184, 0.3);
        }
        
        .border-glow {
            box-shadow: 0 0 20px rgba(148, 163, 184, 0.1);
        }
    </style>
</head>
<body class="bg-slate-900 font-sans">
    <!-- Landing Page -->
    <div id="landingPage" class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900">
        <!-- Header -->
        <header class="gradient-bg text-slate-100 border-b border-slate-700">
            <nav class="container mx-auto px-6 py-6 flex justify-between items-center">
                <div class="text-3xl font-bold text-slate-100 text-glow">🌟 AuroraZity</div>
                <div class="space-x-4">
                    <button onclick="showLogin('admin')" class="btn-primary text-slate-100 px-6 py-3 rounded-xl font-semibold text-sm uppercase tracking-wide">Admin Login</button>
                    <button onclick="showLogin('buyer')" class="btn-secondary text-slate-100 px-6 py-3 rounded-xl font-semibold text-sm uppercase tracking-wide">Buyer Login</button>
                    <button onclick="showRegister()" class="bg-gradient-to-r from-slate-600 to-slate-500 text-slate-100 px-6 py-3 rounded-xl font-semibold text-sm uppercase tracking-wide hover:from-slate-500 hover:to-slate-400 transition-all duration-300 transform hover:scale-105">Register</button>
                </div>
            </nav>
        </header>

        <!-- Hero Section -->
        <section id="heroSection" class="relative text-slate-100 py-32 bg-cover bg-center hero-gradient" style="background-image: url('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 1200 600%22><rect fill=%22%230f172a%22 width=%221200%22 height=%22600%22/><g fill=%22%231e293b%22 opacity=%220.4%22><polygon points=%22600,0 800,200 600,400 400,200%22/><polygon points=%22200,100 400,300 200,500 0,300%22/><polygon points=%221000,100 1200,300 1000,500 800,300%22/></g></svg>');">
            <div class="container mx-auto px-6 text-center relative z-10">
                <h1 id="heroTitle" class="text-6xl font-bold mb-8 text-slate-100 text-glow leading-tight">Your Property, Our Priority</h1>
                <p id="heroSubtitle" class="text-xl mb-12 max-w-3xl mx-auto text-slate-300 leading-relaxed">Experience premium property management with AuroraZity. Where your real estate dreams meet professional excellence in a sophisticated, modern platform.</p>
                <div class="space-x-6">
                    <button onclick="showLogin('admin')" class="btn-primary text-slate-100 px-10 py-4 rounded-xl font-semibold text-lg uppercase tracking-wide transform hover:scale-105">Get Started as Admin</button>
                    <button onclick="showLogin('buyer')" class="btn-secondary text-slate-100 px-10 py-4 rounded-xl font-semibold text-lg uppercase tracking-wide transform hover:scale-105">Browse Properties</button>
                    <button onclick="showRegister()" class="bg-gradient-to-r from-slate-600 to-slate-500 text-slate-100 px-10 py-4 rounded-xl font-semibold text-lg uppercase tracking-wide hover:from-slate-500 hover:to-slate-400 transition-all duration-300 transform hover:scale-105">Register Now</button>
                </div>
            </div>
        </section>

        <!-- Static Data Section -->
        <section id="staticDataSection" class="py-20 bg-slate-800">
            <div class="container mx-auto px-6">
                <div id="staticDataContent" class="grid md:grid-cols-3 gap-8 text-center">
                    <div class="glass-effect p-8 rounded-2xl shadow-2xl card-hover border-glow">
                        <h3 class="text-4xl font-bold text-slate-100 mb-3 text-glow">500+</h3>
                        <p class="text-slate-300 text-lg font-medium">Properties Listed</p>
                    </div>
                    <div class="glass-effect p-8 rounded-2xl shadow-2xl card-hover border-glow">
                        <h3 class="text-4xl font-bold text-slate-100 mb-3 text-glow">1000+</h3>
                        <p class="text-slate-300 text-lg font-medium">Happy Customers</p>
                    </div>
                    <div class="glass-effect p-8 rounded-2xl shadow-2xl card-hover border-glow">
                        <h3 class="text-4xl font-bold text-slate-100 mb-3 text-glow">50+</h3>
                        <p class="text-slate-300 text-lg font-medium">Cities Covered</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="py-20 bg-slate-900">
            <div class="container mx-auto px-6">
                <h2 class="text-4xl font-bold text-center mb-16 text-slate-100 text-glow">Why Choose AuroraZity?</h2>
                <div class="grid md:grid-cols-3 gap-8">
                    <div class="text-center p-8 glass-effect rounded-2xl card-hover border-glow">
                        <div class="text-5xl mb-6">🏠</div>
                        <h3 class="text-2xl font-semibold mb-4 text-slate-100">Property Management</h3>
                        <p class="text-slate-300 leading-relaxed">Complete control over your property portfolio with easy add, edit, and remove functionality in a sophisticated interface.</p>
                    </div>
                    <div class="text-center p-8 glass-effect rounded-2xl card-hover border-glow">
                        <div class="text-5xl mb-6">👥</div>
                        <h3 class="text-2xl font-semibold mb-4 text-slate-100">Dual Portal System</h3>
                        <p class="text-slate-300 leading-relaxed">Separate interfaces for administrators and buyers with tailored experiences designed for maximum efficiency.</p>
                    </div>
                    <div class="text-center p-8 glass-effect rounded-2xl card-hover border-glow">
                        <div class="text-5xl mb-6">🎨</div>
                        <h3 class="text-2xl font-semibold mb-4 text-slate-100">Customizable Landing Page</h3>
                        <p class="text-slate-300 leading-relaxed">Dynamic background settings and content management for a personalized, professional experience.</p>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Login Modal -->
    <div id="loginModal" class="fixed inset-0 bg-black bg-opacity-80 hidden items-center justify-center z-50 backdrop-blur-sm">
        <div class="glass-effect rounded-2xl p-10 max-w-md w-full mx-4 fade-in border-glow">
            <div class="flex justify-between items-center mb-8">
                <div class="flex-1 text-center">
                    <h2 id="loginTitle" class="text-3xl font-bold text-slate-100 text-glow"></h2>
                    <p class="text-slate-300 mt-3 text-lg">Enter your credentials to continue</p>
                </div>
                <button type="button" onclick="closeLogin()" class="text-slate-400 hover:text-slate-200 text-3xl transition-colors">&times;</button>
            </div>
            <form id="loginForm" onsubmit="handleLogin(event)">
                <div class="mb-6">
                    <label class="block text-slate-200 text-sm font-semibold mb-3 uppercase tracking-wide">Username</label>
                    <input type="text" id="username" class="input-field w-full px-4 py-3 rounded-xl text-slate-100 placeholder-slate-400" placeholder="Enter your username" required>
                </div>
                <div class="mb-8">
                    <label class="block text-slate-200 text-sm font-semibold mb-3 uppercase tracking-wide">Password</label>
                    <input type="password" id="password" class="input-field w-full px-4 py-3 rounded-xl text-slate-100 placeholder-slate-400" placeholder="Enter your password" required>
                </div>
                <div class="flex justify-between items-center">
                    <button type="button" onclick="closeLogin()" class="text-slate-400 hover:text-slate-200 transition-colors font-medium">Cancel</button>
                    <button type="submit" class="btn-primary text-slate-100 px-8 py-3 rounded-xl font-semibold uppercase tracking-wide">Login</button>
                </div>
            </form>
            <!-- <div class="mt-6 p-4 glass-effect rounded-xl text-sm text-slate-300 border border-slate-600">
                <strong class="text-slate-100">Demo Credentials:</strong><br>
                Admin: admin / admin123<br>
                Buyer: buyer / buyer123<br><br>
                <strong class="text-slate-100">Or register as a new buyer!</strong>
            </div> -->
        </div>
    </div>

    <!-- Admin Portal -->
    <div id="adminPortal" class="hidden min-h-screen bg-slate-900">
        <header class="gradient-bg border-b border-slate-700">
            <div class="container mx-auto px-6 py-6 flex justify-between items-center">
                <h1 class="text-3xl font-bold text-slate-100 text-glow">🌟 AuroraZity Admin Portal</h1>
                <div class="flex items-center space-x-6">
                    <span class="text-slate-300 text-lg">Welcome, Admin</span>
                    <button onclick="logout()" class="bg-gradient-to-r from-red-600 to-red-500 text-white px-6 py-3 rounded-xl font-semibold hover:from-red-500 hover:to-red-400 transition-all duration-300 transform hover:scale-105">Logout</button>
                </div>
            </div>
        </header>

        <div class="container mx-auto px-6 py-10">
            <!-- Admin Dashboard Tabs -->
            <div class="mb-10">
                <div class="border-b border-slate-700">
                    <nav class="-mb-px flex space-x-8">
                        <button onclick="showAdminTab('properties')" id="propertiesTab" class="admin-tab active border-b-2 border-slate-300 py-3 px-4 text-sm font-semibold text-slate-100 uppercase tracking-wide">Manage Properties</button>
                        <button onclick="showAdminTab('landing')" id="landingTab" class="admin-tab border-b-2 border-transparent py-3 px-4 text-sm font-semibold text-slate-400 hover:text-slate-200 hover:border-slate-400 uppercase tracking-wide transition-all duration-300">Landing Page Settings</button>
                    </nav>
                </div>
            </div>

            <!-- Properties Management Tab -->
            <div id="propertiesTabContent" class="admin-tab-content">
                <!-- Add Property Form -->
                <div class="glass-effect rounded-2xl shadow-2xl p-8 mb-10 border-glow">
                <h2 class="text-2xl font-bold mb-6 text-slate-100 text-glow">Add New Property</h2>
                <form id="addPropertyForm" onsubmit="addProperty(event)" class="grid md:grid-cols-3 gap-6">
                   <div>
                        <label class="block text-slate-200 text-sm font-semibold mb-3 uppercase tracking-wide">Property Media (Images/Videos)</label>
                        <input type="file" id="propertyMedia" accept="image/*,video/*" multiple class="input-field w-full px-4 py-3 rounded-xl text-slate-100 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-slate-600 file:text-slate-100 hover:file:bg-slate-500">
                    </div>

                    <div>
                        <label class="block text-slate-200 text-sm font-semibold mb-3 uppercase tracking-wide">Property Name</label>
                        <input type="text" id="propertyName" class="input-field w-full px-4 py-3 rounded-xl text-slate-100 placeholder-slate-400" placeholder="Enter property name" required>
                    </div>
                    <div>
                        <label class="block text-slate-200 text-sm font-semibold mb-3 uppercase tracking-wide">Price</label>
                        <input type="number" id="propertyPrice" class="input-field w-full px-4 py-3 rounded-xl text-slate-100 placeholder-slate-400" placeholder="Enter price" required>
                    </div>
                    <div>
                        <label class="block text-slate-200 text-sm font-semibold mb-3 uppercase tracking-wide">Location</label>
                        <input type="text" id="propertyLocation" class="input-field w-full px-4 py-3 rounded-xl text-slate-100 placeholder-slate-400" placeholder="Enter location" required>
                    </div>
                    <div>
                        <label class="block text-slate-200 text-sm font-semibold mb-3 uppercase tracking-wide">Category</label>
                        <select id="propertyCategory" class="input-field w-full px-4 py-3 rounded-xl text-slate-100" required>
                            <option value="">Select Category</option>
                            <option value="Residential">Residential</option>
                            <option value="Commercial">Commercial</option>
                            <option value="Industrial">Industrial</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-slate-200 text-sm font-semibold mb-3 uppercase tracking-wide">Type</label>
                        <select id="propertyType" class="input-field w-full px-4 py-3 rounded-xl text-slate-100" required>
                            <option value="">Select Type</option>
                            <option value="House">House</option>
                            <option value="Apartment">Apartment</option>
                            <option value="Condo">Condo</option>
                            <option value="Villa">Villa</option>
                            <option value="Office">Office</option>
                            <option value="Retail">Retail</option>
                            <option value="Warehouse">Warehouse</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-slate-200 text-sm font-semibold mb-3 uppercase tracking-wide">Area (sq ft)</label>
                        <input type="number" id="propertyArea" class="input-field w-full px-4 py-3 rounded-xl text-slate-100 placeholder-slate-400" placeholder="Enter area" required>
                    </div>
                    <div>
                        <label class="block text-slate-200 text-sm font-semibold mb-3 uppercase tracking-wide">Rooms</label>
                        <input type="number" id="propertyRooms" class="input-field w-full px-4 py-3 rounded-xl text-slate-100 placeholder-slate-400" placeholder="Enter rooms" required>
                    </div>
                    <div>
                        <label class="block text-slate-200 text-sm font-semibold mb-3 uppercase tracking-wide">Kitchens</label>
                        <input type="number" id="propertyKitchens" class="input-field w-full px-4 py-3 rounded-xl text-slate-100 placeholder-slate-400" placeholder="Enter kitchens" required>
                    </div>
                    <div>
                        <label class="block text-slate-200 text-sm font-semibold mb-3 uppercase tracking-wide">Floors</label>
                        <input type="number" id="propertyFloors" class="input-field w-full px-4 py-3 rounded-xl text-slate-100 placeholder-slate-400" placeholder="Enter floors" required>
                    </div>
                    <div>
                        <label class="block text-slate-200 text-sm font-semibold mb-3 uppercase tracking-wide">Bathrooms</label>
                        <input type="number" id="propertyBathrooms" class="input-field w-full px-4 py-3 rounded-xl text-slate-100 placeholder-slate-400" placeholder="Enter bathrooms" required>
                    </div>
                    <div>
                        <label class="block text-slate-200 text-sm font-semibold mb-3 uppercase tracking-wide">Parking</label>
                        <input type="number" id="propertyParking" class="input-field w-full px-4 py-3 rounded-xl text-slate-100 placeholder-slate-400" placeholder="Enter parking" required>
                    </div>
                    <div>
                        <label class="block text-slate-200 text-sm font-semibold mb-3 uppercase tracking-wide">Year Built</label>
                        <input type="number" id="propertyYear" class="input-field w-full px-4 py-3 rounded-xl text-slate-100 placeholder-slate-400" placeholder="Enter year built" required>
                    </div>
                    <div class="md:col-span-3">
                        <label class="block text-slate-200 text-sm font-semibold mb-3 uppercase tracking-wide">Description</label>
                        <textarea id="propertyDescription" rows="4" class="input-field w-full px-4 py-3 rounded-xl text-slate-100 placeholder-slate-400" placeholder="Enter property description" required></textarea>
                    </div>
                    <div class="md:col-span-3">
                        <button type="submit" class="bg-gradient-to-r from-green-600 to-green-500 text-white px-8 py-4 rounded-xl font-semibold uppercase tracking-wide hover:from-green-500 hover:to-green-400 transition-all duration-300 transform hover:scale-105">Add Property</button>
                    </div>
                </form>
            </div>

            <!-- Properties List -->
            <div class="glass-effect rounded-2xl shadow-2xl p-8 border-glow">
                <h2 class="text-2xl font-bold mb-6 text-slate-100 text-glow">Manage Properties</h2>
                <div id="adminPropertiesList" class="space-y-6">
                    <!-- Properties will be loaded here -->
                </div>
            </div>
            </div>

            <!-- Landing Page Settings Tab -->
            <div id="landingTabContent" class="admin-tab-content hidden">
                <div class="grid md:grid-cols-2 gap-8">
                    <!-- Background Settings -->
                    <div class="glass-effect rounded-2xl shadow-2xl p-8 border-glow">
                        <h2 class="text-2xl font-bold mb-6 text-slate-100 text-glow">Background Settings</h2>
                        <form onsubmit="updateBackground(event)">
                            <div class="mb-6">
                                <label class="block text-slate-200 text-sm font-semibold mb-3 uppercase tracking-wide">Upload Image from Computer</label>
                                <input type="file" id="backgroundFile" accept="image/*" onchange="handleFileUpload()" class="input-field w-full px-4 py-3 rounded-xl text-slate-100 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-slate-600 file:text-slate-100 hover:file:bg-slate-500">
                                <p class="text-xs text-slate-400 mt-2">Supported formats: JPG, PNG, GIF, WebP (Max 5MB)</p>
                            </div>
                            <div class="mb-6">
                                <label class="block text-slate-200 text-sm font-semibold mb-3 uppercase tracking-wide">Or use Image URL</label>
                                <input type="url" id="backgroundUrl" placeholder="https://example.com/image.jpg" class="input-field w-full px-4 py-3 rounded-xl text-slate-100 placeholder-slate-400">
                            </div>
                            <div class="mb-6">
                                <label class="block text-slate-200 text-sm font-semibold mb-3 uppercase tracking-wide">Or choose preset:</label>
                                <select id="backgroundPreset" onchange="selectPresetBackground()" class="input-field w-full px-4 py-3 rounded-xl text-slate-100">
                                    <option value="">Select Preset</option>
                                    <option value="geometric">Geometric Pattern</option>
                                    <option value="cityscape">City Skyline</option>
                                    <option value="modern">Modern Architecture</option>
                                    <option value="luxury">Luxury Interior</option>
                                </select>
                            </div>
                            <div id="imagePreview" class="mb-6 hidden">
                                <label class="block text-slate-200 text-sm font-semibold mb-3 uppercase tracking-wide">Preview:</label>
                                <div class="border border-slate-600 rounded-xl p-3 glass-effect">
                                    <img id="previewImg" src="" alt="Background preview" class="max-w-full h-32 object-cover rounded-lg">
                                </div>
                            </div>
                            <div class="flex space-x-4">
                                <button type="submit" class="bg-gradient-to-r from-blue-600 to-blue-500 text-white px-8 py-3 rounded-xl font-semibold uppercase tracking-wide hover:from-blue-500 hover:to-blue-400 transition-all duration-300 transform hover:scale-105">Update Background</button>
                                <button type="button" onclick="clearBackground()" class="bg-gradient-to-r from-slate-600 to-slate-500 text-white px-8 py-3 rounded-xl font-semibold uppercase tracking-wide hover:from-slate-500 hover:to-slate-400 transition-all duration-300 transform hover:scale-105">Clear</button>
                            </div>
                        </form>
                    </div>

                    <!-- Hero Content Settings -->
                    <div class="glass-effect rounded-2xl shadow-2xl p-8 border-glow">
                        <h2 class="text-2xl font-bold mb-6 text-slate-100 text-glow">Hero Content</h2>
                        <form onsubmit="updateHeroContent(event)">
                            <div class="mb-6">
                                <label class="block text-slate-200 text-sm font-semibold mb-3 uppercase tracking-wide">Main Title</label>
                                <input type="text" id="heroTitleInput" value="Your Property, Our Priority" class="input-field w-full px-4 py-3 rounded-xl text-slate-100 placeholder-slate-400" required>
                            </div>
                            <div class="mb-6">
                                <label class="block text-slate-200 text-sm font-semibold mb-3 uppercase tracking-wide">Subtitle</label>
                                <textarea id="heroSubtitleInput" rows="4" class="input-field w-full px-4 py-3 rounded-xl text-slate-100 placeholder-slate-400" required>Experience premium property management with AuroraZity. Where your real estate dreams meet professional excellence in a sophisticated, modern platform.</textarea>
                            </div>
                            <button type="submit" class="bg-gradient-to-r from-green-600 to-green-500 text-white px-8 py-3 rounded-xl font-semibold uppercase tracking-wide hover:from-green-500 hover:to-green-400 transition-all duration-300 transform hover:scale-105">Update Content</button>
                        </form>
                    </div>

                    <!-- Static Data Settings
                    <div class="bg-white rounded-lg shadow-md p-6 md:col-span-2">
                        <h2 class="text-xl font-bold mb-4 text-gray-800">Statistics Section</h2>
                        <form onsubmit="updateStaticData(event)" class="grid md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">Stat 1 Number</label>
                                <input type="text" id="stat1Number" value="500+" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-black-500" required>
                                <label class="block text-gray-700 text-sm font-bold mb-2 mt-2">Stat 1 Label</label>
                                <input type="text" id="stat1Label" value="Properties Listed" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-black-500" required>
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">Stat 2 Number</label>
                                <input type="text" id="stat2Number" value="1000+" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-black-500" required>
                                <label class="block text-gray-700 text-sm font-bold mb-2 mt-2">Stat 2 Label</label>
                                <input type="text" id="stat2Label" value="Happy Customers" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-black-500" required>
                            </div>
                            <div>
                                <label class="block text-gray-700 text-sm font-bold mb-2">Stat 3 Number</label>
                                <input type="text" id="stat3Number" value="50+" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-black-500" required>
                                <label class="block text-gray-700 text-sm font-bold mb-2 mt-2">Stat 3 Label</label>
                                <input type="text" id="stat3Label" value="Cities Covered" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-black-500" required>
                            </div>
                            <div class="md:col-span-3">
                                <button type="submit" class="bg-black-500 text-white px-6 py-2 rounded-lg hover:bg-black-600 transition">Update Statistics</button>
                            </div>
                        </form>
                    </div> -->
                </div>
            </div>

        </div>
    </div>

    <!-- Buyer Portal -->
    <div id="buyerPortal" class="hidden min-h-screen bg-slate-900">
        <header class="gradient-bg border-b border-slate-700">
            <div class="container mx-auto px-6 py-6 flex justify-between items-center">
                <h1 class="text-3xl font-bold text-slate-100 text-glow">🌟 AuroraZity Buyer Portal</h1>
                <div class="flex items-center space-x-6">
                    <span class="text-slate-300 text-lg">Welcome, Buyer</span>
                    <button onclick="logout()" class="bg-gradient-to-r from-red-600 to-red-500 text-white px-6 py-3 rounded-xl font-semibold hover:from-red-500 hover:to-red-400 transition-all duration-300 transform hover:scale-105">Logout</button>
                </div>
            </div>
        </header>

        <div class="container mx-auto px-6 py-10">
            <!-- Buyer Profile -->
            <div class="glass-effect rounded-2xl shadow-2xl p-8 mb-10 border-glow">
                <h2 class="text-2xl font-bold mb-6 text-slate-100 text-glow">Your Profile</h2>
                <div id="buyerProfileContent" class="grid md:grid-cols-2 gap-6">
                    <!-- Profile content will be loaded here -->
                </div>
                <div class="mt-8">
                    <button onclick="showContactDealer()" class="bg-gradient-to-r from-blue-600 to-blue-500 text-white px-8 py-3 rounded-xl font-semibold uppercase tracking-wide hover:from-blue-500 hover:to-blue-400 transition-all duration-300 transform hover:scale-105">Contact Dealer</button>
                </div>
            </div>

            <!-- Buyer Dashboard Tabs -->
            <div class="mb-10">
                <div class="border-b border-slate-700">
                    <nav class="-mb-px flex space-x-8">
                        <button onclick="showBuyerTab('browse')" id="browseTab" class="buyer-tab active border-b-2 border-slate-300 py-3 px-4 text-sm font-semibold text-slate-100 uppercase tracking-wide">Browse Properties</button>
                        <button onclick="showBuyerTab('interested')" id="interestedTab" class="buyer-tab border-b-2 border-transparent py-3 px-4 text-sm font-semibold text-slate-400 hover:text-slate-200 hover:border-slate-400 uppercase tracking-wide transition-all duration-300">Interested Properties</button>
                    </nav>
                </div>
            </div>

            <!-- Browse Properties Tab -->
            <div id="browseTabContent" class="buyer-tab-content">
                <!-- Property Filters -->
                <div class="glass-effect rounded-2xl shadow-2xl p-8 mb-8 border-glow">
                    <h3 class="text-xl font-bold mb-6 text-slate-100 text-glow">Filter Properties</h3>
                    <div class="grid md:grid-cols-4 gap-6">
                        <div>
                            <label class="block text-slate-200 text-sm font-semibold mb-3 uppercase tracking-wide">Property Category</label>
                            <select id="filterCategory" onchange="filterProperties()" class="input-field w-full px-4 py-3 rounded-xl text-slate-100">
                                <option value="">All Categories</option>
                                <option value="Residential">Residential Property</option>
                                <option value="Commercial">Commercial Property</option>
                                <option value="Industrial">Industrial Property</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-slate-200 text-sm font-semibold mb-3 uppercase tracking-wide">Property Type</label>
                            <select id="filterType" onchange="filterProperties()" class="input-field w-full px-4 py-3 rounded-xl text-slate-100">
                                <option value="">All Types</option>
                                <option value="House">House</option>
                                <option value="Apartment">Apartment</option>
                                <option value="Condo">Condo</option>
                                <option value="Villa">Villa</option>
                                <option value="Office">Office</option>
                                <option value="Retail">Retail</option>
                                <option value="Warehouse">Warehouse</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-slate-200 text-sm font-semibold mb-3 uppercase tracking-wide">Max Price</label>
                            <input type="number" id="filterMaxPrice" onchange="filterProperties()" placeholder="Enter max price" class="input-field w-full px-4 py-3 rounded-xl text-slate-100 placeholder-slate-400">
                        </div>
                        <div>
                            <label class="block text-slate-200 text-sm font-semibold mb-3 uppercase tracking-wide">Location</label>
                            <input type="text" id="filterLocation" onchange="filterProperties()" placeholder="Enter location" class="input-field w-full px-4 py-3 rounded-xl text-slate-100 placeholder-slate-400">
                        </div>
                    </div>
                </div>

                <!-- Properties List -->
                <div class="glass-effect rounded-2xl shadow-2xl p-8 border-glow">
                    <h2 class="text-2xl font-bold mb-6 text-slate-100 text-glow">Available Properties</h2>
                    <div id="buyerPropertiesList" class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                        <!-- Properties will be loaded here -->
                    </div>
                </div>
            </div>

            <!-- Interested Properties Tab -->
            <div id="interestedTabContent" class="buyer-tab-content hidden">
                <div class="glass-effect rounded-2xl shadow-2xl p-8 border-glow">
                    <h2 class="text-2xl font-bold mb-6 text-slate-100 text-glow">Your Interested Properties</h2>
                    <div id="interestedPropertiesList" class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                        <!-- Interested properties will be loaded here -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Registration Modal -->
    <div id="registerModal" class="fixed inset-0 bg-black bg-opacity-80 hidden items-center justify-center z-50 backdrop-blur-sm">
        <div class="glass-effect rounded-2xl p-10 max-w-lg w-full mx-4 fade-in max-h-screen overflow-y-auto border-glow">
            <div class="flex justify-between items-center mb-8">
                <div class="flex-1 text-center">
                    <h2 class="text-3xl font-bold text-slate-100 text-glow">Register as Buyer</h2>
                    <p class="text-slate-300 mt-3 text-lg">Create your account to start browsing properties</p>
                </div>
                <button type="button" onclick="closeRegister()" class="text-slate-400 hover:text-slate-200 text-3xl transition-colors">&times;</button>
            </div>
            <form id="registerForm" onsubmit="handleRegistration(event)">
                <div class="grid md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-slate-200 text-sm font-semibold mb-3 uppercase tracking-wide">First Name</label>
                        <input type="text" id="regFirstName" class="input-field w-full px-4 py-3 rounded-xl text-slate-100 placeholder-slate-400" placeholder="Enter first name" required>
                    </div>
                    <div>
                        <label class="block text-slate-200 text-sm font-semibold mb-3 uppercase tracking-wide">Last Name</label>
                        <input type="text" id="regLastName" class="input-field w-full px-4 py-3 rounded-xl text-slate-100 placeholder-slate-400" placeholder="Enter last name" required>
                    </div>
                </div>
                <div class="mb-6">
                    <label class="block text-slate-200 text-sm font-semibold mb-3 uppercase tracking-wide">Email</label>
                    <input type="email" id="regEmail" class="input-field w-full px-4 py-3 rounded-xl text-slate-100 placeholder-slate-400" placeholder="Enter email address" required>
                </div>
                <div class="mb-6">
                    <label class="block text-slate-200 text-sm font-semibold mb-3 uppercase tracking-wide">Phone</label>
                    <input type="tel" id="regPhone" class="input-field w-full px-4 py-3 rounded-xl text-slate-100 placeholder-slate-400" placeholder="Enter phone number" required>
                </div>
                <div class="mb-6">
                    <label class="block text-slate-200 text-sm font-semibold mb-3 uppercase tracking-wide">Username</label>
                    <input type="text" id="regUsername" class="input-field w-full px-4 py-3 rounded-xl text-slate-100 placeholder-slate-400" placeholder="Choose username" required>
                </div>
                <div class="mb-6">
                    <label class="block text-slate-200 text-sm font-semibold mb-3 uppercase tracking-wide">Password</label>
                    <input type="password" id="regPassword" class="input-field w-full px-4 py-3 rounded-xl text-slate-100 placeholder-slate-400" placeholder="Create password" required>
                </div>
                <div class="grid md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-slate-200 text-sm font-semibold mb-3 uppercase tracking-wide">Min Budget</label>
                        <input type="number" id="regBudgetMin" class="input-field w-full px-4 py-3 rounded-xl text-slate-100 placeholder-slate-400" placeholder="Enter min budget" required>
                    </div>
                    <div>
                        <label class="block text-slate-200 text-sm font-semibold mb-3 uppercase tracking-wide">Max Budget</label>
                        <input type="number" id="regBudgetMax" class="input-field w-full px-4 py-3 rounded-xl text-slate-100 placeholder-slate-400" placeholder="Enter max budget" required>
                    </div>
                </div>
                <div class="mb-6">
                    <label class="block text-slate-200 text-sm font-semibold mb-3 uppercase tracking-wide">Property Types</label>
                    <div class="grid grid-cols-2 gap-4">
                        <label class="flex items-center text-slate-200">
                            <input type="checkbox" value="House" class="mr-3 property-type-checkbox w-4 h-4 text-slate-600 bg-slate-700 border-slate-600 rounded focus:ring-slate-500"> House
                        </label>
                        <label class="flex items-center text-slate-200">
                            <input type="checkbox" value="Apartment" class="mr-3 property-type-checkbox w-4 h-4 text-slate-600 bg-slate-700 border-slate-600 rounded focus:ring-slate-500"> Apartment
                        </label>
                        <label class="flex items-center text-slate-200">
                            <input type="checkbox" value="Condo" class="mr-3 property-type-checkbox w-4 h-4 text-slate-600 bg-slate-700 border-slate-600 rounded focus:ring-slate-500"> Condo
                        </label>
                        <label class="flex items-center text-slate-200">
                            <input type="checkbox" value="Villa" class="mr-3 property-type-checkbox w-4 h-4 text-slate-600 bg-slate-700 border-slate-600 rounded focus:ring-slate-500"> Villa
                        </label>
                    </div>
                </div>
                <div class="mb-8">
                    <label class="block text-slate-200 text-sm font-semibold mb-3 uppercase tracking-wide">Preferred Locations</label>
                    <textarea id="regLocations" placeholder="Enter preferred locations separated by commas" class="input-field w-full px-4 py-3 rounded-xl text-slate-100 placeholder-slate-400" rows="4" required></textarea>
                </div>
                <div class="flex justify-between items-center">
                    <button type="button" onclick="closeRegister()" class="text-slate-400 hover:text-slate-200 transition-colors font-medium">Cancel</button>
                    <button type="submit" class="bg-gradient-to-r from-slate-600 to-slate-500 text-white px-8 py-3 rounded-xl font-semibold uppercase tracking-wide hover:from-slate-500 hover:to-slate-400 transition-all duration-300 transform hover:scale-105">Register</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Contact Dealer Modal -->
    <div id="contactModal" class="fixed inset-0 bg-black bg-opacity-80 hidden items-center justify-center z-50 backdrop-blur-sm">
        <div class="glass-effect rounded-2xl p-10 max-w-md w-full mx-4 fade-in border-glow">
            <h2 class="text-3xl font-bold mb-6 text-slate-100 text-glow">Contact Dealer</h2>
            <div class="mb-8 p-6 glass-effect rounded-xl border border-slate-600">
                <h3 class="font-semibold text-slate-200 mb-4 text-lg">Dealer Information</h3>
                <div class="space-y-2 text-slate-300">
                    <p><strong class="text-slate-100">Name:</strong> Sarah Johnson</p>
                    <p><strong class="text-slate-100">Email:</strong> sarah.johnson@aurorazity.com</p>
                    <p><strong class="text-slate-100">Phone:</strong> (555) 987-6543</p>
                    <p><strong class="text-slate-100">Office:</strong> Downtown Branch</p>
                </div>
            </div>
            <form onsubmit="sendMessage(event)">
                <div class="mb-8">
                    <label class="block text-slate-200 text-sm font-semibold mb-3 uppercase tracking-wide">Your Message</label>
                    <textarea rows="5" class="input-field w-full px-4 py-3 rounded-xl text-slate-100 placeholder-slate-400" placeholder="Hi Sarah, I'm interested in discussing available properties..." required></textarea>
                </div>
                <div class="flex justify-between">
                    <button type="button" onclick="closeContactModal()" class="text-slate-400 hover:text-slate-200 transition-colors font-medium">Cancel</button>
                    <button type="submit" class="bg-gradient-to-r from-blue-600 to-blue-500 text-white px-8 py-3 rounded-xl font-semibold uppercase tracking-wide hover:from-blue-500 hover:to-blue-400 transition-all duration-300 transform hover:scale-105">Send Message</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Sample property data storage
        // let properties = [
        //     {
        //         id: 1,
        //         name: "Luxury Downtown Apartment",
        //         price: 650000,
        //         location: "Downtown",
        //         category: "Residential",
        //         type: "Apartment",
        //         area: 1200,
        //         rooms: 2,
        //         kitchens: 1,
        //         floors: 1,
        //         bathrooms: 2,
        //         parking: 1,
        //         yearBuilt: 2020,
        //         description: "Modern 2-bedroom apartment with city views and premium amenities."
        //     },
        //     {
        //         id: 2,
        //         name: "Suburban Family House",
        //         price: 450000,
        //         location: "Suburbs",
        //         category: "Residential",
        //         type: "House",
        //         area: 2500,
        //         rooms: 4,
        //         kitchens: 1,
        //         floors: 2,
        //         bathrooms: 3,
        //         parking: 2,
        //         yearBuilt: 2018,
        //         description: "Spacious 4-bedroom house with garden and garage in quiet neighborhood."
        //     },
        //     {
        //         id: 3,
        //         name: "Waterfront Condo",
        //         price: 750000,
        //         location: "Waterfront",
        //         category: "Residential",
        //         type: "Condo",
        //         area: 1800,
        //         rooms: 3,
        //         kitchens: 1,
        //         floors: 1,
        //         bathrooms: 2,
        //         parking: 2,
        //         yearBuilt: 2021,
        //         description: "Beautiful 3-bedroom condo with ocean views and beach access."
        //     },
        //     {
        //         id: 4,
        //         name: "Modern Office Space",
        //         price: 850000,
        //         location: "Business District",
        //         category: "Commercial",
        //         type: "Office",
        //         area: 3000,
        //         rooms: 8,
        //         kitchens: 1,
        //         floors: 1,
        //         bathrooms: 4,
        //         parking: 10,
        //         yearBuilt: 2019,
        //         description: "Premium office space with modern amenities and excellent location."
        //     },
        //     {
        //         id: 5,
        //         name: "Luxury Villa",
        //         price: 1200000,
        //         location: "Hills",
        //         category: "Residential",
        //         type: "Villa",
        //         area: 4500,
        //         rooms: 6,
        //         kitchens: 2,
        //         floors: 3,
        //         bathrooms: 5,
        //         parking: 4,
        //         yearBuilt: 2022,
        //         description: "Stunning luxury villa with panoramic views and premium finishes."
        //     },
        //     {
        //         id: 6,
        //         name: "Industrial Warehouse",
        //         price: 950000,
        //         location: "Industrial Zone",
        //         category: "Industrial",
        //         type: "Warehouse",
        //         area: 8000,
        //         rooms: 2,
        //         kitchens: 0,
        //         floors: 1,
        //         bathrooms: 2,
        //         parking: 20,
        //         yearBuilt: 2017,
        //         description: "Large warehouse facility with loading docks and office space."
        //     }
        // ];

        // User storage
        let registeredUsers = [
            {
                username: 'buyer',
                password: 'buyer123',
                firstName: 'John',
                lastName: 'Smith',
                email: 'john.smith@email.com',
                phone: '(555) 123-4567',
                budgetMin: 500000,
                budgetMax: 750000,
                propertyTypes: ['House', 'Condo'],
                locations: 'Downtown, Suburbs'
            }
        ];

        let currentUser = null;
        let nextPropertyId = 7;
        let interestedProperties = [];

        // Login functionality
        function showLogin(userType) {
            document.getElementById('loginModal').classList.remove('hidden');
            document.getElementById('loginModal').classList.add('flex');
            document.getElementById('loginTitle').textContent = userType === 'admin' ? 'Admin Login' : 'Buyer Login';
            document.getElementById('loginForm').dataset.userType = userType;
        }

        function closeLogin() {
            document.getElementById('loginModal').classList.add('hidden');
            document.getElementById('loginModal').classList.remove('flex');
            document.getElementById('loginForm').reset();
        }

        function handleLogin(event) {
            event.preventDefault();
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            const userType = event.target.dataset.userType;

            // Admin authentication
            if (userType === 'admin' && username === 'admin' && password === 'admin123') {
                currentUser = { type: userType, username: username };
                closeLogin();
                showPortal(userType);
                return;
            }

            // Buyer authentication - check registered users
            if (userType === 'buyer') {
                const user = registeredUsers.find(u => u.username === username && u.password === password);
                if (user) {
                    currentUser = { type: userType, username: username, userData: user };
                    closeLogin();
                    showPortal(userType);
                    return;
                }
            }

            alert('Invalid credentials. Please check your username and password or register if you don\'t have an account.');
        }

         function handleLogin(event) {
            event.preventDefault();
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            const userType = event.target.dataset.userType;

            // Admin authentication (hardcoded)
            if (userType === 'admin' && username === 'admin' && password === 'admin123') {
                currentUser = { type: userType, username: username };
                closeLogin();
                showPortal(userType);
                return;
            }

            // Buyer authentication via PHP
            if (userType === 'buyer') {
                const data = { username, password };

                fetch('php/login_buyer.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: new URLSearchParams(data)
                })
                .then(res => res.json())
                .then(response => {
                    if (response.status === 'success') {
                        currentUser = { type: userType, username: username, userData: response.userData };
                        closeLogin();
                        showPortal(userType);
                    } else {
                        alert(response.message);
                    }
                })
                .catch(err => console.error('Error:', err));
            }
        }


        // Registration functionality
        function showRegister() {
            document.getElementById('registerModal').classList.remove('hidden');
            document.getElementById('registerModal').classList.add('flex');
        }

        function closeRegister() {
            document.getElementById('registerModal').classList.add('hidden');
            document.getElementById('registerModal').classList.remove('flex');
            document.getElementById('registerForm').reset();
        }

        // function handleRegistration(event) {
        //     event.preventDefault();
            
        //     const username = document.getElementById('regUsername').value;
        //     const password = document.getElementById('regPassword').value;
        //     const firstName = document.getElementById('regFirstName').value;
        //     const lastName = document.getElementById('regLastName').value;
        //     const email = document.getElementById('regEmail').value;
        //     const phone = document.getElementById('regPhone').value;
        //     const budgetMin = parseInt(document.getElementById('regBudgetMin').value);
        //     const budgetMax = parseInt(document.getElementById('regBudgetMax').value);
        //     const locations = document.getElementById('regLocations').value;

        //     // Get selected property types
        //     const propertyTypeCheckboxes = document.querySelectorAll('.property-type-checkbox:checked');
        //     const propertyTypes = Array.from(propertyTypeCheckboxes).map(cb => cb.value);

        //     // Check if username already exists
        //     if (registeredUsers.find(u => u.username === username)) {
        //         alert('Username already exists. Please choose a different username.');
        //         return;
        //     }

        //     // Check if email already exists
        //     if (registeredUsers.find(u => u.email === email)) {
        //         alert('Email already registered. Please use a different email or login with existing account.');
        //         return;
        //     }

        //     // Validate budget
        //     if (budgetMin >= budgetMax) {
        //         alert('Maximum budget must be greater than minimum budget.');
        //         return;
        //     }

        //     // Validate property types
        //     if (propertyTypes.length === 0) {
        //         alert('Please select at least one property type.');
        //         return;
        //     }

        //     // Create new user
        //     const newUser = {
        //         username,
        //         password,
        //         firstName,
        //         lastName,
        //         email,
        //         phone,
        //         budgetMin,
        //         budgetMax,
        //         propertyTypes,
        //         locations
        //     };

        //     registeredUsers.push(newUser);
        //     closeRegister();
        //     alert('Registration successful! You can now login with your credentials.');
        // }

        function handleRegistration(event) {
    event.preventDefault();

    const data = {
        firstName: document.getElementById('regFirstName').value,
        lastName: document.getElementById('regLastName').value,
        email: document.getElementById('regEmail').value,
        phone: document.getElementById('regPhone').value,
        username: document.getElementById('regUsername').value,
        password: document.getElementById('regPassword').value,
        budgetMin: parseInt(document.getElementById('regBudgetMin').value),
        budgetMax: parseInt(document.getElementById('regBudgetMax').value),
        propertyTypes: Array.from(document.querySelectorAll('.property-type-checkbox:checked')).map(cb => cb.value).join(','),
        locations: document.getElementById('regLocations').value
    };

    fetch('php/register_buyer.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: new URLSearchParams(data)
    })
    .then(res => res.json())
    .then(response => {
        if (response.status === 'success') {
            alert(response.message);
            closeRegister();
        } else {
            alert(response.message);
        }
    })
    .catch(err => console.error('Error:', err));
}


        function showPortal(userType) {
            document.getElementById('landingPage').classList.add('hidden');
            
            if (userType === 'admin') {
                document.getElementById('adminPortal').classList.remove('hidden');
                loadAdminProperties();
            } else {
                document.getElementById('buyerPortal').classList.remove('hidden');
                loadBuyerProfile();
                loadBuyerProperties();
            }
        }

        function logout() {
            currentUser = null;
            document.getElementById('adminPortal').classList.add('hidden');
            document.getElementById('buyerPortal').classList.add('hidden');
            document.getElementById('landingPage').classList.remove('hidden');
        }

        // Admin functionality
        // function addProperty(event) {
        //     event.preventDefault();
            
        //     const newProperty = {
        //         id: nextPropertyId++,
        //         name: document.getElementById('propertyName').value,
        //         price: parseInt(document.getElementById('propertyPrice').value),
        //         location: document.getElementById('propertyLocation').value,
        //         category: document.getElementById('propertyCategory').value,
        //         type: document.getElementById('propertyType').value,
        //         area: parseInt(document.getElementById('propertyArea').value),
        //         rooms: parseInt(document.getElementById('propertyRooms').value),
        //         kitchens: parseInt(document.getElementById('propertyKitchens').value),
        //         floors: parseInt(document.getElementById('propertyFloors').value),
        //         bathrooms: parseInt(document.getElementById('propertyBathrooms').value),
        //         parking: parseInt(document.getElementById('propertyParking').value),
        //         yearBuilt: parseInt(document.getElementById('propertyYear').value),
        //         description: document.getElementById('propertyDescription').value
        //     };

        //     properties.push(newProperty);
        //     document.getElementById('addPropertyForm').reset();
        //     loadAdminProperties();
        //     alert('Property added successfully!');
        // }
function addProperty(event) {
    event.preventDefault();

    const formData = new FormData();
    formData.append('action', 'add'); // ✅ add this line!
    formData.append('name', document.getElementById('propertyName').value);
    formData.append('price', parseInt(document.getElementById('propertyPrice').value));
    formData.append('location', document.getElementById('propertyLocation').value);
    formData.append('category', document.getElementById('propertyCategory').value);
    formData.append('type', document.getElementById('propertyType').value);
    formData.append('area', parseInt(document.getElementById('propertyArea').value));
    formData.append('rooms', parseInt(document.getElementById('propertyRooms').value));
    formData.append('kitchens', parseInt(document.getElementById('propertyKitchens').value));
    formData.append('floors', parseInt(document.getElementById('propertyFloors').value));
    formData.append('bathrooms', parseInt(document.getElementById('propertyBathrooms').value));
    formData.append('parking', parseInt(document.getElementById('propertyParking').value));
    formData.append('yearBuilt', parseInt(document.getElementById('propertyYear').value));
    formData.append('description', document.getElementById('propertyDescription').value);

    const mediaFiles = document.getElementById('propertyMedia').files;
    for (let i = 0; i < mediaFiles.length; i++) {
        formData.append('media[]', mediaFiles[i]);
    }

    fetch('php/property.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(response => {
        if (response.status === 'success') {
            alert(response.message);
            document.getElementById('addPropertyForm').reset();
            loadAdminProperties();
        } else {
            alert(response.message);
        }
    })
    .catch(err => console.error('Error:', err));
}




        // function loadAdminProperties() {
        //     const container = document.getElementById('adminPropertiesList');
        //     container.innerHTML = '';

        //     properties.forEach(property => {
        //         const propertyDiv = document.createElement('div');
        //         propertyDiv.className = 'border border-gray-200 rounded-lg p-4 flex justify-between items-start';
        //         propertyDiv.innerHTML = `
        //             <div class="flex-1">
        //                 <h3 class="font-semibold text-lg text-gray-800">${property.name}</h3>
        //                 <p class="text-green-600 font-bold text-xl">$${property.price.toLocaleString()}</p>
        //                 <div class="grid md:grid-cols-2 gap-2 mt-2 text-sm text-gray-600">
        //                     <p><strong>📍 Location:</strong> ${property.location}</p>
        //                     <p><strong>🏷️ Category:</strong> ${property.category}</p>
        //                     <p><strong>🏠 Type:</strong> ${property.type}</p>
        //                     <p><strong>📐 Area:</strong> ${property.area} sq ft</p>
        //                     <p><strong>🛏️ Rooms:</strong> ${property.rooms}</p>
        //                     <p><strong>🍳 Kitchens:</strong> ${property.kitchens}</p>
        //                     <p><strong>🏢 Floors:</strong> ${property.floors}</p>
        //                     <p><strong>🚿 Bathrooms:</strong> ${property.bathrooms}</p>
        //                     <p><strong>🚗 Parking:</strong> ${property.parking}</p>
        //                     <p><strong>📅 Built:</strong> ${property.yearBuilt}</p>
        //                 </div>
        //                 <p class="text-gray-600 mt-2">${property.description}</p>
        //             </div>
        //             <div class="flex space-x-2 ml-4">
        //                 <button onclick="editProperty(${property.id})" class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 transition text-sm">Edit</button>
        //                 <button onclick="deleteProperty(${property.id})" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition text-sm">Delete</button>
        //             </div>
        //         `;
        //         container.appendChild(propertyDiv);
        //     });
        // }

 function loadAdminProperties() {
    const container = document.getElementById('adminPropertiesList');
    container.innerHTML = '';

    fetch('php/property.php?action=get')
    .then(res => res.json())
    .then(properties => {
        properties.forEach(property => {
            const mediaHtml = property.media.map(file => {
                const ext = file.split('.').pop().toLowerCase();
                if(['mp4','webm','ogg'].includes(ext)){
                    return `<video src="uploads/${file}" controls class="w-32 h-20 object-cover mr-2 mb-2 rounded"></video>`;
                } else {
                    return `<img src="uploads/${file}" alt="${property.name}" class="w-32 h-20 object-cover mr-2 mb-2 rounded">`;
                }
            }).join('');

            const propertyDiv = document.createElement('div');
            propertyDiv.className = 'border border-gray-200 rounded-lg p-4 flex justify-between items-start mb-4';
            propertyDiv.innerHTML = `
                <div class="flex-1">
                    <h3 class="font-semibold text-lg text-gray-800">${property.name}</h3>
                    <p class="text-green-600 font-bold text-xl">$${parseInt(property.price).toLocaleString()}</p>
                    <div class="grid md:grid-cols-2 gap-2 mt-2 text-sm text-gray-600">
                        <p><strong>📍 Location:</strong> ${property.location}</p>
                        <p><strong>🏷️ Category:</strong> ${property.category}</p>
                        <p><strong>🏠 Type:</strong> ${property.type}</p>
                        <p><strong>📐 Area:</strong> ${property.area} sq ft</p>
                        <p><strong>🛏️ Rooms:</strong> ${property.rooms}</p>
                        <p><strong>🍳 Kitchens:</strong> ${property.kitchens}</p>
                        <p><strong>🏢 Floors:</strong> ${property.floors}</p>
                        <p><strong>🚿 Bathrooms:</strong> ${property.bathrooms}</p>
                        <p><strong>🚗 Parking:</strong> ${property.parking}</p>
                        <p><strong>📅 Built:</strong> ${property.year_built}</p>
                    </div>
                    <p class="text-gray-600 mt-2">${property.description}</p>
                    <div class="flex flex-wrap mt-2">${mediaHtml}</div>
                </div>
                <div class="flex flex-col space-y-2 ml-4">
                    <button onclick="editProperty(${property.id})" class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600 transition text-sm">Edit</button>
                    <button onclick="deleteProperty(${property.id})" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition text-sm">Delete</button>
                </div>
            `;
            container.appendChild(propertyDiv);
        });
    })
    .catch(err => console.error('Error loading properties:', err));
}




        function editProperty(id) {
            const property = properties.find(p => p.id === id);
            if (property) {
                document.getElementById('propertyName').value = property.name;
                document.getElementById('propertyPrice').value = property.price;
                document.getElementById('propertyLocation').value = property.location;
                document.getElementById('propertyType').value = property.type;
                document.getElementById('propertyDescription').value = property.description;
                
                // Remove the property and let user re-add it (simplified edit)
                deleteProperty(id);
                alert('Property loaded for editing. Make changes and click "Add Property" to save.');
            }
        }

        // function deleteProperty(id) {
        //     if (confirm('Are you sure you want to delete this property?')) {
        //         properties = properties.filter(p => p.id !== id);
        //         loadAdminProperties();
        //         // Also refresh buyer view if it's loaded
        //         if (document.getElementById('buyerPortal').classList.contains('hidden') === false) {
        //             loadBuyerProperties();
        //         }
        //     }
        // }

function deleteProperty(id) {
    if(confirm('Are you sure you want to delete this property?')){
        const formData = new FormData();
        formData.append('action', 'delete');
        formData.append('id', id);

        fetch('php/property.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(response => {
            alert(response.message);
            loadAdminProperties();
        })
        .catch(err => console.error('Error deleting property:', err));
    }
}




        // Buyer functionality
        // function loadBuyerProfile() {
        //     const profileContainer = document.getElementById('buyerProfileContent');
        //     const userData = currentUser.userData;
            
        //     profileContainer.innerHTML = `
        //         <div>
        //             <h3 class="font-semibold text-gray-700 mb-2">Personal Information</h3>
        //             <p><strong>Name:</strong> ${userData.firstName} ${userData.lastName}</p>
        //             <p><strong>Email:</strong> ${userData.email}</p>
        //             <p><strong>Phone:</strong> ${userData.phone}</p>
        //             <p><strong>Budget:</strong> $${userData.budgetMin.toLocaleString()} - $${userData.budgetMax.toLocaleString()}</p>
        //         </div>
        //         <div>
        //             <h3 class="font-semibold text-gray-700 mb-2">Preferences</h3>
        //             <p><strong>Property Types:</strong> ${userData.propertyTypes.join(', ')}</p>
        //             <p><strong>Preferred Locations:</strong> ${userData.locations}</p>
        //             <p><strong>Username:</strong> ${userData.username}</p>
        //         </div>
        //     `;
        // }

        let currentBuyer = { buyerData: null };

function loadBuyerProfile() {
    const profileContainer = document.getElementById('buyerProfileContent');
    const userData = currentUser.userData;
    
    profileContainer.innerHTML = `
        <div>
            <h3 class="font-semibold text-gray-700 mb-2">Personal Information</h3>
            <p><strong>Name:</strong> ${userData.first_name} ${userData.last_name}</p>
            <p><strong>Email:</strong> ${userData.email}</p>
            <p><strong>Phone:</strong> ${userData.phone}</p>
            <p><strong>Budget:</strong> $${userData.budget_min.toLocaleString()} - $${userData.budget_max.toLocaleString()}</p>
        </div>
        <div>
            <h3 class="font-semibold text-gray-700 mb-2">Preferences</h3>
            <p><strong>Property Types:</strong> ${userData.property_types}</p>
            <p><strong>Preferred Locations:</strong> ${userData.locations}</p>
            <p><strong>Username:</strong> ${userData.username}</p>
            <button onclick="editBuyerProfile()" class="mt-2 bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">Edit Profile</button>
        </div>
    `;
}

function editBuyerProfile() {
    const userData = currentUser.userData;
    const profileContainer = document.getElementById('buyerProfileContent');
    
    profileContainer.innerHTML = `
        <div>
            <h3 class="font-semibold text-gray-700 mb-2">Edit Personal Information</h3>
            <input type="text" id="editFirstName" value="${userData.first_name}" class="border p-1 rounded w-full mb-2">
            <input type="text" id="editLastName" value="${userData.last_name}" class="border p-1 rounded w-full mb-2">
            <input type="email" id="editEmail" value="${userData.email}" class="border p-1 rounded w-full mb-2">
            <input type="text" id="editPhone" value="${userData.phone}" class="border p-1 rounded w-full mb-2">
            <input type="number" id="editBudgetMin" value="${userData.budget_min}" class="border p-1 rounded w-full mb-2">
            <input type="number" id="editBudgetMax" value="${userData.budget_max}" class="border p-1 rounded w-full mb-2">
        </div>
        <div>
            <h3 class="font-semibold text-gray-700 mb-2">Edit Preferences</h3>
            <input type="text" id="editPropertyTypes" value="${userData.property_types}" class="border p-1 rounded w-full mb-2">
            <input type="text" id="editLocations" value="${userData.locations}" class="border p-1 rounded w-full mb-2">
            <button onclick="updateBuyerProfile(${userData.id})" class="mt-2 bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600">Save Changes</button>
        </div>
    `;
}

function updateBuyerProfile(buyerId) {
    const data = new FormData();
    data.append('action', 'updateProfile');
    data.append('id', buyerId);
    data.append('firstName', document.getElementById('editFirstName').value);
    data.append('lastName', document.getElementById('editLastName').value);
    data.append('email', document.getElementById('editEmail').value);
    data.append('phone', document.getElementById('editPhone').value);
    data.append('budgetMin', document.getElementById('editBudgetMin').value);
    data.append('budgetMax', document.getElementById('editBudgetMax').value);
    data.append('propertyTypes', document.getElementById('editPropertyTypes').value);
    data.append('locations', document.getElementById('editLocations').value);

    fetch('php/buyer.php', {
        method: 'POST',
        body: data
    })
    .then(res => res.json())
    .then(response => {
        if(response.status === 'success') {
            alert(response.message);
            currentUser.userData = response.userData;
            loadBuyerProfile();
        } else {
            alert(response.message);
        }
    })
    .catch(err => console.error('Error:', err));
}



        // function loadBuyerProperties() {
        //     displayFilteredProperties(properties);
        // }
//         function loadBuyerProperties() {
//     const container = document.getElementById('buyerPropertiesList');
//     container.innerHTML = '';

//     fetch('php/available.php')
//     .then(res => res.json())
//     .then(properties => {
//         properties.forEach(property => {
//             const mediaHtml = property.media.map(file => {
//                 const ext = file.split('.').pop().toLowerCase();
//                 if(['mp4','webm','ogg'].includes(ext)){
//                     return `<video src="uploads/${file}" controls class="w-full h-40 object-cover mb-2 rounded"></video>`;
//                 } else {
//                     return `<img src="uploads/${file}" alt="${property.name}" class="w-full h-40 object-cover mb-2 rounded">`;
//                 }
//             }).join('');

//             const propertyDiv = document.createElement('div');
//             propertyDiv.className = 'border border-gray-200 rounded-lg p-4';
//             propertyDiv.innerHTML = `
//                 <h3 class="font-semibold text-lg text-gray-800">${property.name}</h3>
//                 <p class="text-green-600 font-bold text-xl">$${parseInt(property.price).toLocaleString()}</p>
//                 <p class="text-gray-600">${property.location} | ${property.category} | ${property.type}</p>
//                 <div class="mt-2">${mediaHtml}</div>
//                 <p class="text-gray-600 mt-2">${property.description}</p>
//             `;
//             container.appendChild(propertyDiv);
//         });
//     })
//     .catch(err => console.error('Error loading buyer properties:', err));
// }

let buyerProperties = []; // global array to store fetched properties

function loadBuyerProperties() {
    const container = document.getElementById('buyerPropertiesList');
    container.innerHTML = '';

    fetch('php/available.php')
        .then(res => res.json())
        .then(properties => {
            buyerProperties = properties; // store globally
            displayFilteredProperties(buyerProperties);
        })
        .catch(err => console.error('Error loading buyer properties:', err));
}

function displayFilteredProperties(properties) {
    const container = document.getElementById('buyerPropertiesList');
    container.innerHTML = '';

    properties.forEach(property => {
        const mediaHtml = property.media.map(file => {
            const ext = file.split('.').pop().toLowerCase();
            if(['mp4','webm','ogg'].includes(ext)){
                return `<video src="uploads/${file}" controls class="w-full h-40 object-cover mb-2 rounded"></video>`;
            } else {
                return `<img src="uploads/${file}" alt="${property.name}" class="w-full h-40 object-cover mb-2 rounded">`;
            }
        }).join('');

        const propertyDiv = document.createElement('div');
        propertyDiv.className = 'border border-gray-200 rounded-lg p-4';
        propertyDiv.innerHTML = `
            <h3 class="font-semibold text-lg text-gray-800">${property.name}</h3>
            <p class="text-green-600 font-bold text-xl">$${parseInt(property.price).toLocaleString()}</p>
            <p class="text-gray-600">${property.location} | ${property.category} | ${property.type}</p>
            <div class="mt-2">${mediaHtml}</div>
            <p class="text-gray-600 mt-2">${property.description}</p>
        `;
        container.appendChild(propertyDiv);
    });
}

function filterProperties() {
    const category = document.getElementById('filterCategory').value;
    const type = document.getElementById('filterType').value;
    const maxPrice = document.getElementById('filterMaxPrice').value;
    const location = document.getElementById('filterLocation').value.toLowerCase();

    const filteredProperties = buyerProperties.filter(property => {
        return (!category || property.category === category) &&
               (!type || property.type === type) &&
               (!maxPrice || property.price <= parseInt(maxPrice)) &&
               (!location || property.location.toLowerCase().includes(location));
    });

    displayFilteredProperties(filteredProperties);
}

// Call this function when buyer portal loads
loadBuyerProperties();


        function showContactDealer() {
            document.getElementById('contactModal').classList.remove('hidden');
            document.getElementById('contactModal').classList.add('flex');
        }

        function closeContactModal() {
            document.getElementById('contactModal').classList.add('hidden');
            document.getElementById('contactModal').classList.remove('flex');
        }

         function sendMessage(event) {
             event.preventDefault();
             alert('Message sent successfully! Sarah Johnson will contact you within 24 hours.');
             closeContactModal();
             event.target.reset();
         }

         // Admin tab functionality
         function showAdminTab(tabName) {
             // Hide all tab contents
             document.querySelectorAll('.admin-tab-content').forEach(content => {
                 content.classList.add('hidden');
             });
             
             // Remove active class from all tabs
             document.querySelectorAll('.admin-tab').forEach(tab => {
                 tab.classList.remove('active', 'border-slate-300', 'text-slate-100');
                 tab.classList.add('border-transparent', 'text-slate-400');
             });
             
             // Show selected tab content
             document.getElementById(tabName + 'TabContent').classList.remove('hidden');
             
             // Add active class to selected tab
             const activeTab = document.getElementById(tabName + 'Tab');
             activeTab.classList.add('active', 'border-slate-300', 'text-slate-100');
             activeTab.classList.remove('border-transparent', 'text-slate-400');
         }

         // Buyer tab functionality
         function showBuyerTab(tabName) {
             // Hide all tab contents
             document.querySelectorAll('.buyer-tab-content').forEach(content => {
                 content.classList.add('hidden');
             });
             
             // Remove active class from all tabs
             document.querySelectorAll('.buyer-tab').forEach(tab => {
                 tab.classList.remove('active', 'border-slate-300', 'text-slate-100');
                 tab.classList.add('border-transparent', 'text-slate-400');
             });
             
             // Show selected tab content
             document.getElementById(tabName + 'TabContent').classList.remove('hidden');
             
             // Add active class to selected tab
             const activeTab = document.getElementById(tabName + 'Tab');
             activeTab.classList.add('active', 'border-slate-300', 'text-slate-100');
             activeTab.classList.remove('border-transparent', 'text-slate-400');

             if (tabName === 'interested') {
                 loadInterestedProperties();
             }
         }

        // Landing page customization functions
        let currentBackgroundData = null;

        function handleFileUpload() {
            const fileInput = document.getElementById('backgroundFile');
            const file = fileInput.files[0];
            
            if (!file) return;
            
            // Validate file size (5MB limit)
            if (file.size > 5 * 1024 * 1024) {
                alert('File size must be less than 5MB. Please choose a smaller image.');
                fileInput.value = '';
                return;
            }
            
            // Validate file type
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            if (!allowedTypes.includes(file.type)) {
                alert('Please select a valid image file (JPG, PNG, GIF, or WebP).');
                fileInput.value = '';
                return;
            }
            
            const reader = new FileReader();
            reader.onload = function(e) {
                currentBackgroundData = e.target.result;
                
                // Show preview
                const preview = document.getElementById('imagePreview');
                const previewImg = document.getElementById('previewImg');
                previewImg.src = currentBackgroundData;
                preview.classList.remove('hidden');
                
                // Clear other inputs
                document.getElementById('backgroundUrl').value = '';
                document.getElementById('backgroundPreset').value = '';
            };
            reader.readAsDataURL(file);
        }

        // function updateBackground(event) {
        //     event.preventDefault();
        //     const url = document.getElementById('backgroundUrl').value;
        //     const heroSection = document.getElementById('heroSection');
            
        //     if (currentBackgroundData) {
        //         // Use uploaded file
        //         heroSection.style.backgroundImage = `linear-gradient(rgba(102, 126, 234, 0.8), rgba(118, 75, 162, 0.8)), url('${currentBackgroundData}')`;
        //         alert('Background updated successfully with your uploaded image!');
        //     } else if (url) {
        //         // Use URL
        //         heroSection.style.backgroundImage = `linear-gradient(rgba(102, 126, 234, 0.8), rgba(118, 75, 162, 0.8)), url('${url}')`;
        //         alert('Background updated successfully with the provided URL!');
        //     } else {
        //         alert('Please upload an image, enter a valid image URL, or select a preset.');
        //     }
        // }

    function updateBackground(event){
    event.preventDefault();
    const heroSection = document.getElementById('heroSection');
    const fileInput = document.getElementById('backgroundFile');
    const urlInput = document.getElementById('backgroundUrl');
    const presetSelect = document.getElementById('backgroundPreset');

    const formData = new FormData();
    
    if(fileInput.files[0]){
        formData.append('action','update');
        formData.append('type','file');
        formData.append('background', fileInput.files[0]);
    } else if(urlInput.value){
        formData.append('action','update');
        formData.append('type','url');
        formData.append('value', urlInput.value);
    } else if(presetSelect.value){
        formData.append('action','update');
        formData.append('type','preset');
        formData.append('value', presetSelect.value);
    } else {
        alert('Please upload a file, enter a URL, or select a preset.');
        return;
    }

    fetch('php/background.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if(data.status === 'success'){
            alert(data.message);
            loadBackground();
        } else {
            alert(data.message);
        }
    })
    .catch(err => console.error(err));
}

/////////////////%22
 function loadBackground(){
     const heroSection = document.getElementById('heroSection');
     fetch('php/background.php?action=get')
     .then(res => res.json())
     .then(data => {
         if(!data) return;

         if(data.type === 'file'){
             heroSection.style.backgroundImage = `linear-gradient(rgba(102,126,234,0.8), rgba(118,75,162,0.8)), url('uploads/${data.value}')`;
         } else if(data.type === 'url'){
             heroSection.style.backgroundImage = `linear-gradient(rgba(102,126,234,0.8), rgba(118,75,162,0.8)), url('${data.value}')`;
         } else if(data.type === 'preset'){
             document.getElementById('backgroundPreset').value = data.value;
             selectPresetBackground();
         }
     });
 }

window.addEventListener('DOMContentLoaded', loadBackground);



        // function clearBackground() {
        //     // Reset to default background
        //     const heroSection = document.getElementById('heroSection');
        //     heroSection.style.backgroundImage = "linear-gradient(rgba(102, 126, 234, 0.8), rgba(118, 75, 162, 0.8)), url('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 1200 600%22><rect fill=%22%23667eea%22 width=%221200%22 height=%22600%22/><g fill=%22%23764ba2%22 =%220.3%22><polygon points=%22600,0 800,200 600,400 400,200%22/><polygon points=%22200,100 400,300 200,500 0,300%22/><polygon points=%221000,100 1200,300 1000,500 800,300%22/></g></svg>')";
            
        //     // Clear all inputs
        //     document.getElementById('backgroundFile').value = '';
        //     document.getElementById('backgroundUrl').value = '';
        //     document.getElementById('backgroundPreset').value = '';
        //     document.getElementById('imagePreview').classList.add('hidden');
        //     currentBackgroundData = null;
            
        //     alert('Background reset to default!');
        // }
function clearBackground(){
    fetch('php/background.php', {
        method: 'POST',
        body: new URLSearchParams({action:'update', type:'preset', value:''})
    }).then(()=> {
        document.getElementById('backgroundFile').value = '';
        document.getElementById('backgroundUrl').value = '';
        document.getElementById('backgroundPreset').value = '';
        document.getElementById('imagePreview').classList.add('hidden');
        currentBackgroundData = null;
        loadBackground();
        alert('Background reset to default!');
    });
}


         function selectPresetBackground() {
             const preset = document.getElementById('backgroundPreset').value;
             const heroSection = document.getElementById('heroSection');
             
             const presets = {
                 geometric: "linear-gradient(rgba(102, 126, 234, 0.8), rgba(118, 75, 162, 0.8)), url('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 1200 600%22><rect fill=%22%23667eea%22 width=%221200%22 height=%22600%22/><g fill=%22%23764ba2%22 opacity=%220.3%22><polygon points=%22600,0 800,200 600,400 400,200%22/><polygon points=%22200,100 400,300 200,500 0,300%22/><polygon points=%221000,100 1200,300 1000,500 800,300%22/></g></svg>')",
                 cityscape: "linear-gradient(rgba(102, 126, 234, 0.8), rgba(118, 75, 162, 0.8)), url('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 1200 600%22><rect fill=%22%23667eea%22 width=%221200%22 height=%22600%22/><g fill=%22%23764ba2%22 opacity=%220.4%22><rect x=%22100%22 y=%22200%22 width=%2280%22 height=%22400%22/><rect x=%22200%22 y=%22150%22 width=%2260%22 height=%22450%22/><rect x=%22280%22 y=%22180%22 width=%2270%22 height=%22420%22/><rect x=%22370%22 y=%22120%22 width=%2290%22 height=%22480%22/><rect x=%22480%22 y=%22160%22 width=%2275%22 height=%22440%22/></g></svg>')",
                 modern: "linear-gradient(rgba(102, 126, 234, 0.8), rgba(118, 75, 162, 0.8)), url('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 1200 600%22><rect fill=%22%23667eea%22 width=%221200%22 height=%22600%22/><g fill=%22%23764ba2%22 opacity=%220.3%22><circle cx=%22200%22 cy=%22200%22 r=%22100%22/><circle cx=%22600%22 cy=%22300%22 r=%22150%22/><circle cx=%221000%22 cy=%22200%22 r=%22120%22/></g></svg>')",
                 luxury: "linear-gradient(rgba(102, 126, 234, 0.8), rgba(118, 75, 162, 0.8)), url('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 1200 600%22><rect fill=%22%23667eea%22 width=%221200%22 height=%22600%22/><g fill=%22%23764ba2%22 opacity=%220.2%22><path d=%22M0,300 Q300,100 600,300 T1200,300 L1200,600 L0,600 Z%22/></g></svg>')"
             };
             
             if (preset && presets[preset]) {
                 heroSection.style.backgroundImage = presets[preset];
                 // Clear other inputs when preset is selected
                 document.getElementById('backgroundUrl').value = '';
                 document.getElementById('backgroundFile').value = '';
                 document.getElementById('imagePreview').classList.add('hidden');
                 currentBackgroundData = null;
             }
         }

        // function updateHeroContent(event) {
        //     event.preventDefault();
        //     const title = document.getElementById('heroTitleInput').value;
        //     const subtitle = document.getElementById('heroSubtitleInput').value;
            
        //     document.getElementById('heroTitle').textContent = title;
        //     document.getElementById('heroSubtitle').textContent = subtitle;
            
        //     alert('Hero content updated successfully!');
        // }

                    
// Update hero content (POST)
// Update hero content (POST)
        function updateHeroContent(event) {
            event.preventDefault();
            const title = document.getElementById('heroTitleInput').value;
            const subtitle = document.getElementById('heroSubtitleInput').value;

            fetch('php/content.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: `title=${encodeURIComponent(title)}&subtitle=${encodeURIComponent(subtitle)}`
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    document.getElementById('heroTitle').textContent = title;
                    document.getElementById('heroSubtitle').textContent = subtitle;
                    alert(data.message);
                } else {
                    alert(data.message);
                }
            });
        }

        // Load hero content on page load (GET)
        function loadHeroContent() {
            fetch('php/content.php')
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    document.getElementById('heroTitleInput').value = data.data.title;
                    document.getElementById('heroSubtitleInput').value = data.data.subtitle;
                    document.getElementById('heroTitle').textContent = data.data.title;
                    document.getElementById('heroSubtitle').textContent = data.data.subtitle;
                }
            });
        }

        // Call this when admin page loads
        loadHeroContent();




         function updateStaticData(event) {
             event.preventDefault();
             const stat1Number = document.getElementById('stat1Number').value;
             const stat1Label = document.getElementById('stat1Label').value;
             const stat2Number = document.getElementById('stat2Number').value;
             const stat2Label = document.getElementById('stat2Label').value;
             const stat3Number = document.getElementById('stat3Number').value;
             const stat3Label = document.getElementById('stat3Label').value;
             
             document.getElementById('staticDataContent').innerHTML = `
                 <div class="bg-white p-6 rounded-lg shadow-md">
                     <h3 class="text-2xl font-bold text-purple-600 mb-2">${stat1Number}</h3>
                     <p class="text-gray-600">${stat1Label}</p>
                 </div>
                 <div class="bg-white p-6 rounded-lg shadow-md">
                     <h3 class="text-2xl font-bold text-purple-600 mb-2">${stat2Number}</h3>
                     <p class="text-gray-600">${stat2Label}</p>
                 </div>
                 <div class="bg-white p-6 rounded-lg shadow-md">
                     <h3 class="text-2xl font-bold text-purple-600 mb-2">${stat3Number}</h3>
                     <p class="text-gray-600">${stat3Label}</p>
                 </div>
             `;
             
             alert('Statistics updated successfully!');
         }

        // Property filtering
        // function filterProperties() {
        //     const category = document.getElementById('filterCategory').value;
        //     const type = document.getElementById('filterType').value;
        //     const maxPrice = document.getElementById('filterMaxPrice').value;
        //     const location = document.getElementById('filterLocation').value.toLowerCase();
            
        //     let filteredProperties = properties.filter(property => {
        //         return (!category || property.category === category) &&
        //                (!type || property.type === type) &&
        //                (!maxPrice || property.price <= parseInt(maxPrice)) &&
        //                (!location || property.location.toLowerCase().includes(location));
        //     });
            
        //     displayFilteredProperties(filteredProperties);
        // }

        function displayFilteredProperties(filteredProperties) {
            const container = document.getElementById('buyerPropertiesList');
            container.innerHTML = '';

            filteredProperties.forEach(property => {
                const propertyDiv = document.createElement('div');
                propertyDiv.className = 'property-card bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm';
                propertyDiv.innerHTML = createPropertyCard(property);
                container.appendChild(propertyDiv);
            });
        }

         function createPropertyCard(property) {
             const isInterested = interestedProperties.includes(property.id);
             const buttonText = isInterested ? 'Remove Interest' : 'Show Interest';
             const buttonClass = isInterested ? 'bg-gradient-to-r from-red-600 to-red-500 hover:from-red-500 hover:to-red-400' : 'bg-gradient-to-r from-slate-600 to-slate-500 hover:from-slate-500 hover:to-slate-400';
             
             return `
                 <div class="glass-effect p-6 rounded-2xl card-hover border-glow">
                     <div class="text-4xl mb-4">${getPropertyIcon(property.type)}</div>
                     <h3 class="font-bold text-xl text-slate-100 mb-3 text-glow">${property.name}</h3>
                     <p class="text-green-400 font-bold text-2xl mb-4">$${property.price.toLocaleString()}</p>
                     <div class="text-sm text-slate-300 space-y-2 mb-4">
                         <p><strong class="text-slate-200">📍 Location:</strong> ${property.location}</p>
                         <p><strong class="text-slate-200">🏷️ Category:</strong> ${property.category}</p>
                         <p><strong class="text-slate-200">🏠 Type:</strong> ${property.type}</p>
                         <p><strong class="text-slate-200">📐 Area:</strong> ${property.area} sq ft</p>
                         <p><strong class="text-slate-200">🛏️ Rooms:</strong> ${property.rooms} | <strong class="text-slate-200">🚿 Baths:</strong> ${property.bathrooms}</p>
                         <p><strong class="text-slate-200">🚗 Parking:</strong> ${property.parking} | <strong class="text-slate-200">📅 Built:</strong> ${property.yearBuilt}</p>
                     </div>
                     <p class="text-slate-300 text-sm mb-6 leading-relaxed">${property.description}</p>
                     <button onclick="togglePropertyInterest(${property.id})" class="w-full ${buttonClass} text-white py-3 rounded-xl font-semibold uppercase tracking-wide transition-all duration-300 transform hover:scale-105">${buttonText}</button>
                 </div>
             `;
         }

        function getPropertyIcon(type) {
            const icons = {
                'House': '🏠',
                'Apartment': '🏢',
                'Condo': '🏙️',
                'Villa': '🏰',
                'Office': '🏢',
                'Retail': '🏪',
                'Warehouse': '🏭',
                'Factory': '🏭'
            };
            return icons[type] || '🏠';
        }

        function togglePropertyInterest(propertyId) {
            const index = interestedProperties.indexOf(propertyId);
            if (index > -1) {
                interestedProperties.splice(index, 1);
                alert('Property removed from your interested list!');
            } else {
                interestedProperties.push(propertyId);
                alert('Property added to your interested list!');
            }
            
            // Refresh the current view
            if (!document.getElementById('browseTabContent').classList.contains('hidden')) {
                filterProperties();
            } else {
                loadInterestedProperties();
            }
        }

        function loadInterestedProperties() {
            const container = document.getElementById('interestedPropertiesList');
            container.innerHTML = '';

            const interested = properties.filter(p => interestedProperties.includes(p.id));
            
            if (interested.length === 0) {
                container.innerHTML = '<p class="text-gray-500 text-center py-8">No properties marked as interested yet. Browse properties to add some!</p>';
                return;
            }

            interested.forEach(property => {
                const propertyDiv = document.createElement('div');
                propertyDiv.className = 'property-card bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm';
                propertyDiv.innerHTML = createPropertyCard(property);
                container.appendChild(propertyDiv);
            });
        }
    </script>
<script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'97d1af7982bdc51e',t:'MTc1NzUzNjI1MC4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>
</html>
