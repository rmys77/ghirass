<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admission & Registration</title>



    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet"><!-- External CSS -->
    <link rel="stylesheet" href="Style/CSS/navbar.css">
    <link rel="stylesheet" href="/Style/CSS/responsive.css">

    <style>
        /* ===== RESET ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* ===== BODY ===== */
        body {
            background-color: #f5f5f5;
            padding-top: 90px;
        }

        /* ===== HEADER BANNER ===== */
        .header-banner {
            background: linear-gradient(to right, #a19695, #8b6f47, #c19a6b);
            padding: 25px 0;
            text-align: center;
        }

        .header-banner h1 {
            color: #fff;
            font-size: 2.5em;
            font-weight: 300;
            letter-spacing: 1px;
        }

        .store-section {
            padding: 80px 20px;
            background: #f8f9fa;
        }

        .store-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .store-header {
            text-align: center;
            margin-bottom: 60px;
        }

        .store-header p {
            font-size: 1.2rem;
            color: #000000;
            margin-top: -10px;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .product-card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
        }

        .product-image {
            position: relative;
            height: 350px;
            overflow: hidden;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .product-card:hover img {
            transform: scale(1.1);
        }

        .product-overlay {
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .product-card:hover .product-overlay {
            opacity: 1;
        }

        .btn-view {
            padding: 12px 30px;
            background: #fff;
            border: none;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-view:hover {
            background: #f0f0f0;
            transform: scale(1.05);
        }

        .product-info {
            padding: 25px;
        }

        .product-info h3 {
            font-size: 1.5rem;
            margin-bottom: 10px;
        }

        .product-description {
            font-size: 0.95rem;
            color: #666;
            margin-bottom: 20px;
        }

        .product-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .price {
            font-size: 1.5rem;
            font-weight: 700;
            color: #28a745;
        }

        .btn-cart {
            padding: 10px 20px;
            background: #000000;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-cart:hover {
            background: #128C7E;
        }

        /* ===== MODAL STYLES ===== */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.8);
            animation: fadeIn 0.3s ease;
        }

        .modal.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .modal-content {
            background: #fff;
            border-radius: 16px;
            width: 90%;
            max-width: 1000px;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from {
                transform: translateY(50px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .modal-close {
            position: absolute;
            right: 20px;
            top: 20px;
            font-size: 30px;
            font-weight: bold;
            color: #666;
            cursor: pointer;
            z-index: 10;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #f0f0f0;
            transition: all 0.3s ease;
        }

        .modal-close:hover {
            background: #e0e0e0;
            color: #000;
        }

        .modal-body {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            padding: 40px;
        }

        /* Image Gallery Section */
        .modal-gallery {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .main-image-container {
            width: 100%;
            height: 400px;
            border-radius: 12px;
            overflow: hidden;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .main-image {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .thumbnail-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
            gap: 10px;
        }

        .thumbnail {
            width: 100%;
            height: 80px;
            border-radius: 8px;
            overflow: hidden;
            cursor: pointer;
            border: 3px solid transparent;
            transition: all 0.3s ease;
        }

        .thumbnail:hover {
            border-color: #c19a6b;
        }

        .thumbnail.active {
            border-color: #8b6f47;
        }

        .thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Product Details Section */
        .modal-details {
            display: flex;
            flex-direction: column;
        }

        .modal-details h2 {
            font-size: 2rem;
            margin-bottom: 10px;
            color: #1a1a1a;
        }

        .modal-details .author {
            font-size: 1.1rem;
            color: #666;
            margin-bottom: 20px;
        }

        .modal-price {
            font-size: 2.5rem;
            font-weight: 700;
            color: #c19a6b;
            margin-bottom: 20px;
        }

        .modal-meta {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e0e0e0;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.95rem;
            color: #666;
        }

        .meta-item svg {
            width: 18px;
            height: 18px;
        }

        .btn-add-to-cart {
            width: 100%;
            padding: 15px;
            background: #000000;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 15px;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-add-to-cart:hover {
            background: #128C7E;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(37, 211, 102, 0.3);
        }

        .availability-info {
            background: #e8f5e9;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.95rem;
        }

        .availability-info svg {
            width: 20px;
            height: 20px;
            color: #000000;
        }

        .tabs {
            margin-top: 30px;
        }

        .tab-buttons {
            display: flex;
            gap: 10px;
            border-bottom: 2px solid #e0e0e0;
            margin-bottom: 20px;
        }

        .tab-btn {
            padding: 10px 20px;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1rem;
            color: #666;
            border-bottom: 3px solid transparent;
            transition: all 0.3s ease;
        }

        .tab-btn.active {
            color: #8b6f47;
            border-bottom-color: #8b6f47;
        }

        .tab-content {
            display: none;
            line-height: 1.8;
            color: #555;
        }

        .tab-content.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        .footer {
            background: rgba(139, 115, 85, 0.05);
            padding: 40px 20px;
            text-align: center;
            margin-top: 80px;
        }

        .footer p {
            color: #8b7355;
            font-size: 1em;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .header-banner h1 {
                font-size: 2rem;
            }

            .modal-body {
                grid-template-columns: 1fr;
                padding: 20px;
            }

            .main-image-container {
                height: 300px;
            }

            .modal-details h2 {
                font-size: 1.5rem;
            }

            .modal-price {
                font-size: 2rem;
            }
        }
    </style>
</head>

<body>

    <!-- ===== NAVBAR ===== -->
    <?php include __DIR__ . '/navbar.php'; ?>

    <!-- ===== PAGE HEADER ===== -->
    <div class="header-banner">
        <h1>Digital books to support your learning</h1>
    </div>

    <!-- ===== STORE SECTION ===== -->
    <section class="store-section">
        <div class="store-container">

            <div class="store-header">
                <p>Explore our collection of Islamic learning materials</p>
            </div>

            <div class="products-grid">

                <div class="product-card">
                    <div class="product-image">
                        <img src="Style/IMG/praybook.png" alt="How to Pray">
                        <div class="product-overlay">
                            <button class="btn-view" onclick="openModal('product1')">View Details</button>
                        </div>
                    </div>
                    <div class="product-info">
                        <h3>How to Pray</h3>
                        <p class="product-description">
                            Complete guide to Islamic prayer with step-by-step instructions
                        </p>
                        <div class="product-footer">
                            <span class="price">$9.99</span>
                            <a href="#" class="btn-cart"
                                onclick="reserveBook('How to Pray', '$9.99'); return false;">Reserve Your Book</a>
                        </div>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">
                        <img src="Style/IMG/sabihbook.png" alt="Quran Basics">
                        <div class="product-overlay">
                            <button class="btn-view" onclick="openModal('product2')">View Details</button>
                        </div>
                    </div>
                    <div class="product-info">
                        <h3>Quran Basics</h3>
                        <p class="product-description">
                            Introduction to Quranic Arabic and Tajweed rules
                        </p>
                        <div class="product-footer">
                            <span class="price">$12.99</span>
                            <a href="#" class="btn-cart"
                                onclick="reserveBook('Quran Basics', '$12.99'); return false;">Reserve Your Book</a>
                        </div>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-image">
                        <img src="Style/IMG/whobook.png" alt="Islamic History">
                        <div class="product-overlay">
                            <button class="btn-view" onclick="openModal('product3')">View Details</button>
                        </div>
                    </div>
                    <div class="product-info">
                        <h3>Islamic History</h3>
                        <p class="product-description">
                            Journey through Islamic civilization and heritage
                        </p>
                        <div class="product-footer">
                            <span class="price">$14.99</span>
                            <a href="#" class="btn-cart"
                                onclick="reserveBook('Islamic History', '$14.99'); return false;">Reserve Your Book</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== MODAL FOR PRODUCT DETAILS ===== -->
    <div id="productModal" class="modal">
        <div class="modal-content">
            <span class="modal-close" onclick="closeModal()">&times;</span>

            <div class="modal-body">
                <!-- Image Gallery -->
                <div class="modal-gallery">
                    <div class="main-image-container">
                        <img id="mainImage" class="main-image" src="" alt="Product Image">
                    </div>
                    <div class="thumbnail-container" id="thumbnailContainer">
                        <!-- Thumbnails will be populated by JavaScript -->
                    </div>
                </div>

                <!-- Product Details -->
                <div class="modal-details">
                    <h2 id="modalTitle"></h2>
                    <p class="author" id="modalAuthor"></p>
                    <div class="modal-price" id="modalPrice"></div>

                    <div class="availability-info">
                        <svg fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                        <span id="availabilityText"></span>
                    </div>

                    <div class="modal-meta">
                        <div class="meta-item">
                            <svg fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V12a1 1 0 11-2 0V4.804z" />
                            </svg>
                            <span id="modalFormat">TTC</span>
                        </div>
                    </div>



                    <a href="#" id="modalReserveBtn" class="btn-add-to-cart">
                        <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z" />
                        </svg>
                        Reserve Your Book
                    </a>

                    <!-- Tabs for Description and Details -->
                    <div class="tabs">
                        <div class="tab-buttons">
                            <button class="tab-btn active" onclick="switchTab('description')">Description</button>
                            <button class="tab-btn" onclick="switchTab('details')">Détails du produit</button>
                        </div>

                        <div id="descriptionTab" class="tab-content active">
                            <p id="modalDescription"></p>
                        </div>

                        <div id="detailsTab" class="tab-content">
                            <p id="modalDetails"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== SCRIPT ===== -->
    <script>
        // REPLACE WITH YOUR ACTUAL WHATSAPP NUMBER (including country code, no + or spaces)
        const WHATSAPP_NUMBER = '212XXXXXXXXX'; // Example: '212612345678' for Morocco

        // Function to reserve book via WhatsApp
        function reserveBook(bookTitle, price) {
            const message = `Hello! I would like to reserve the book: *${bookTitle}* (${price})`;
            const whatsappURL = `https://wa.me/${WHATSAPP_NUMBER}?text=${encodeURIComponent(message)}`;
            window.open(whatsappURL, '_blank');
        }

        // Product data with multiple images
        const products = {
            product1: {
                title: "How to Pray",
                author: "Islamic Studies Series",
                price: "$9.99",
                availability: "Sur commande",
                format: "TTC",
                description: "Complete guide to Islamic prayer with step-by-step instructions. This comprehensive book covers all aspects of Salah, from purification to the final greetings. Perfect for new Muslims and those wanting to perfect their prayer.",
                details: "Format: Digital PDF • Pages: 150 • Language: English & Arabic • Includes: Illustrations and diagrams",
                images: [
                    "Style/IMG/praybook.png",
                    "Style/IMG/bookprayinfo.jpeg",
                    "Style/IMG/bookinfopray.jpeg"
                ]
            },
            product2: {
                title: "Quran Basics",
                author: "Tajweed Foundation",
                price: "$12.99",
                availability: "In Stock",
                format: "TTC",
                description: "Introduction to Quranic Arabic and Tajweed rules. Learn the proper pronunciation and recitation of the Holy Quran with detailed explanations.",
                details: "Format: Digital PDF  • Pages: 200 • Language: English • Includes:",
                images: [
                    "Style/IMG/sabihbook.png",
                    "Style/IMG/sabihbook.png",
                    "Style/IMG/sabihbook.png"
                ]
            },
            product3: {
                title: "Islamic History",
                author: "Heritage Publications",
                price: "$14.99",
                availability: "In Stock",
                format: "TTC",
                description: "Journey through Islamic civilization and heritage. Explore the rich history of Islam from its beginning to the modern era, featuring key events, personalities, and achievements.",
                details: "Format: Digital PDF • Pages: 300 • Language: English • Includes: Maps and timelines",
                images: [
                    "Style/IMG/whobook.png",
                    "Style/IMG/bookinfopray.png",
                    "Style/IMG/whobook.png"
                ]
            },
            dostoevsky: {
                title: "Notes from Underground & Other Stories",
                author: "by Fyodor Dostoevsky",
                price: "52,00 MAD",
                availability: "Si disponible chez le distributeur au Maroc : commande traitée en 3 à 6 jours, sinon 3 à 4 semaines.",
                format: "TTC",
                description: "With an introduction and Notes by David Rampton, Department of English, University of Ottawa. Notes from Underground and Other Stories is a comprehensive collection of Dostoevsky's short stories that reveal his special sympathy for the solitary and dispossessed. His psychological issues and subtly combine rich characterization and philosophical speculation.",
                details: "Format: Paperback • Publisher: Wordsworth Editions • Language: English • ISBN: Classic Literature Collection",
                images: [
                    "/mnt/user-data/uploads/1769736282009_image.png",
                    "/mnt/user-data/uploads/1769736282009_image.png",
                    "/mnt/user-data/uploads/1769736282009_image.png"
                ]
            }
        };

        // Open modal and populate with product data
        function openModal(productId) {
            const product = products[productId];
            const modal = document.getElementById('productModal');

            // Populate modal with product data
            document.getElementById('modalTitle').textContent = product.title;
            document.getElementById('modalAuthor').textContent = product.author;
            document.getElementById('modalPrice').textContent = product.price;
            document.getElementById('availabilityText').textContent = product.availability;
            document.getElementById('modalFormat').textContent = product.format;
            document.getElementById('modalDescription').textContent = product.description;
            document.getElementById('modalDetails').textContent = product.details;

            // Set main image
            document.getElementById('mainImage').src = product.images[0];

            // Update modal reserve button
            const modalReserveBtn = document.getElementById('modalReserveBtn');
            modalReserveBtn.onclick = function (e) {
                e.preventDefault();
                reserveBook(product.title, product.price);
            };

            // Populate thumbnails
            const thumbnailContainer = document.getElementById('thumbnailContainer');
            thumbnailContainer.innerHTML = '';
            product.images.forEach((image, index) => {
                const thumbnail = document.createElement('div');
                thumbnail.className = `thumbnail ${index === 0 ? 'active' : ''}`;
                thumbnail.innerHTML = `<img src="${image}" alt="Product image ${index + 1}">`;
                thumbnail.onclick = () => changeImage(image, thumbnail);
                thumbnailContainer.appendChild(thumbnail);
            });

            // Show modal
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        // Close modal
        function closeModal() {
            const modal = document.getElementById('productModal');
            modal.classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        // Change main image
        function changeImage(imageSrc, thumbnail) {
            document.getElementById('mainImage').src = imageSrc;

            // Update active thumbnail
            document.querySelectorAll('.thumbnail').forEach(t => t.classList.remove('active'));
            thumbnail.classList.add('active');
        }


        // Tab switching
        function switchTab(tabName) {
            // Remove active class from all tabs
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));

            // Add active class to selected tab
            event.target.classList.add('active');
            document.getElementById(tabName + 'Tab').classList.add('active');
        }

        // Close modal when clicking outside
        window.onclick = function (event) {
            const modal = document.getElementById('productModal');
            if (event.target === modal) {
                closeModal();
            }
        }

        // Navbar scroll effect
        
    </script>
    <footer class="footer">
        <p>© 2024 Ghiras Academy. All rights reserved.</p>
        <p style="margin-top: 10px;">Empowering Muslims through authentic Islamic education</p>
    </footer>
<script src="Style/JS/navbar.js"></script>
</body>

</html>