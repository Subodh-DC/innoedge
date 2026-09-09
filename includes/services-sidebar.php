<div class="sidebar-widget service-sidebar-single">

                        <!-- Service Categories -->
                        <div class="widget-box category-list">
                            <h4 class="sidebar-title">Our Services</h4>

                            <div class="sidebar-service-list">
                                <ul>
                                    <li>
                                        <a href="it-infrastructure-security-solutions.html">
                                            IT Infrastructure & Security Solutions
                                            <i class="fas fa-arrow-right"></i>
                                        </a>
                                    </li>

                                    <li>
                                        <a href="office-automation-solutions.html">
                                            Office Automation Solutions
                                            <i class="fas fa-arrow-right"></i>
                                        </a>
                                    </li>

                                    <li>
                                        <a href="digital-transformation-services.html">
                                            Digital Transformation Services
                                            <i class="fas fa-arrow-right"></i>
                                        </a>
                                    </li>

                                    <li>
                                        <a href="digital-evaluation.html">
                                            Digital Evaluation
                                            <i class="fas fa-arrow-right"></i>
                                        </a>
                                    </li>

                                    <li>
                                        <a href="manpower-services.html">
                                            Manpower Services
                                            <i class="fas fa-arrow-right"></i>
                                        </a>
                                    </li>

                                    <li>
                                        <a href="it-rental-services.html">
                                            Manpower Services
                                            <i class="fas fa-arrow-right"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>

    <!-- Contact Box -->
    <div class="widget-box service-details-help bg-dark">
        <div class="bg image">
            <img src="assets/images/service/details-bg.webp" alt="IT Services">
        </div>

        <div class="service-details-content">

            <div class="icon">
                <img src="assets/images/icons/contact.png" alt="Contact">
            </div>

            <h2 class="help-title">
                Need Professional <br>
                IT Solutions?
            </h2>

            <p class="text">
                Get expert support for IT infrastructure, office automation,
                security systems, digital transformation, interactive panels,
                and managed IT services tailored to your business needs.
            </p>

            <div class="help-contact">
                <a href="contact.html" class="theme-btn br-30">
                    <span class="link-effect">
                        <span class="effect-1">Contact Us</span>
                        <span class="effect-1">Contact Us</span>
                    </span>

                    <span class="arrow-all">
                        <i>
                            <svg width="16" height="19" viewBox="0 0 12 12" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M2 6H10M10 6L6 2M10 6L6 10" stroke="#1053f3" stroke-width="1.5"
                                    stroke-linecap="round" stroke-linejoin="round">
                                </path>
                            </svg>

                            <svg width="16" height="19" viewBox="0 0 12 12" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M2 6H10M10 6L6 2M10 6L6 10" stroke="#1053f3" stroke-width="1.5"
                                    stroke-linecap="round" stroke-linejoin="round">
                                </path>
                            </svg>
                        </i>
                    </span>
                </a>
            </div>

        </div>
    </div>

</div>

<!-- for detect current page -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    const currentPage = window.location.pathname.split("/").pop();

    document.querySelectorAll(".sidebar-service-list li").forEach(function (item) {
        item.classList.remove("current");
    });

    document.querySelectorAll(".sidebar-service-list a").forEach(function (link) {
        const href = link.getAttribute("href");

        if (href === currentPage) {
            link.parentElement.classList.add("current");
        }
    });
});
</script>