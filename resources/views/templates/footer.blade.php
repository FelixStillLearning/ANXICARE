	<!-- js -->
	<script src="../../vendors/scripts/core.js"></script>
    <script src="https://kit.fontawesome.com/1cf6ec8ecf.js" crossorigin="anonymous"></script>
	<script src="../../vendors/scripts/script.min.js"></script>
	<script src="../../vendors/scripts/process.js"></script>
	<script src="../../vendors/scripts/layout-settings.js"></script>
	<script src="../../src/plugins/apexcharts/apexcharts.min.js"></script>
	<script src="../../src/plugins/datatables/js/jquery.dataTables.min.js"></script>
	<script src="../../src/plugins/datatables/js/dataTables.bootstrap4.min.js"></script>
	<script src="../../src/plugins/datatables/js/dataTables.responsive.min.js"></script>
	<script src="../../src/plugins/datatables/js/responsive.bootstrap4.min.js"></script>
	<script src="../../vendors/scripts/dashboard.js"></script>
    @stack('script')
</body>
</html>

@if (auth()->user()->role == 'pasien')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toolbar functionality
        const toolbar = document.querySelector('.toolbar');
        const editor = document.querySelector('.editor-content');

        toolbar.addEventListener('click', function(e) {
            if (e.target.closest('button')) {
                e.preventDefault();
                const command = e.target.closest('button').dataset.command;
                document.execCommand(command, false, null);
            }
        });

        // Font family and size change handlers
        const fontFamily = document.querySelector('select:first-of-type');
        const fontSize = document.querySelector('select:last-of-type');

        fontFamily.addEventListener('change', function() {
            document.execCommand('fontName', false, this.value);
        });

        fontSize.addEventListener('change', function() {
            document.execCommand('fontSize', false, this.value);
        });

        // Save button handler
        const saveButton = document.querySelector('.save-button');
        saveButton.addEventListener('click', function() {
            // Add your save logic here
            alert('Jurnal berhasil disimpan!');
        });
    });
</script>

<script>
    const hamburger = document.querySelector('.hamburger');
    const navLinks = document.querySelector('.nav-links');
    const overlay = document.querySelector('.overlay');
    const links = document.querySelectorAll('.nav-links a');

    // Toggle mobile menu
    hamburger.addEventListener('click', () => {
        hamburger.classList.toggle('active');
        navLinks.classList.toggle('active');
        overlay.classList.toggle('active');
        document.body.style.overflow = navLinks.classList.contains('active') ? 'hidden' : 'auto';
    });

    // Close mobile menu when clicking overlay
    overlay.addEventListener('click', () => {
        hamburger.classList.remove('active');
        navLinks.classList.remove('active');
        overlay.classList.remove('active');
        document.body.style.overflow = 'auto';
    });

    // Close mobile menu when clicking a link
    links.forEach(link => {
        link.addEventListener('click', () => {
            hamburger.classList.remove('active');
            navLinks.classList.remove('active');
            overlay.classList.remove('active');
            document.body.style.overflow = 'auto';
            
            // Handle active state
            links.forEach(l => l.classList.remove('active'));
            link.classList.add('active');
        });
    });

    // Add hover effect for feature cards
    const featureCards = document.querySelectorAll('.feature-card');
    featureCards.forEach(card => {
        card.addEventListener('mouseenter', () => {
            card.style.transform = 'translateY(-5px)';
            card.style.transition = 'transform 0.3s ease';
        });
        card.addEventListener('mouseleave', () => {
            card.style.transform = 'translateY(0)';
        });
    });
</script>
<script>
    const carousel = document.querySelector('.carousel-container');
    const cards = document.querySelectorAll('.card');
    const dots = document.querySelectorAll('.dot');
    const prevButton = document.getElementById('prev');
    const nextButton = document.getElementById('next');
    let currentIndex = 0;

    function updateCarousel() {
        const cardWidth = cards[0].offsetWidth;
        const gap = 16; // Adjusted gap value
        carousel.style.transform = `translateX(-${currentIndex * (cardWidth + gap)}px)`;

        dots.forEach((dot, index) => {
            dot.classList.toggle('active', index === currentIndex);
        });
    }

    nextButton.addEventListener('click', () => {
        if (currentIndex < cards.length - 1) {
            currentIndex++;
        } else {
            currentIndex = 0; // Loop back to start
        }
        updateCarousel();
    });

    prevButton.addEventListener('click', () => {
        if (currentIndex > 0) {
            currentIndex--;
        } else {
            currentIndex = cards.length - 1; // Loop back to end
        }
        updateCarousel();
    });

    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => {
            currentIndex = index;
            updateCarousel();
        });
    });

    updateCarousel();
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
@stack('script')
</body>
</html>
@endif