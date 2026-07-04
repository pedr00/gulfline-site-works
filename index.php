<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gulfline Site Works | Site Development & Excavation</title>
    <meta name="description" content="Site development, excavation, grading, drainage prep, and land clearing for Florida property owners, builders, and small commercial projects.">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>

<body>
    <header class="site-header">
        <div class="container header-inner">
            <a href="/" class="site-logo">Gulfline Site Works</a>

            <nav class="site-nav" aria-label="Main navigation">
                <a href="#services">Services</a>
                <a href="#projects">Projects</a>
                <a href="#about">About</a>
                <a href="#faq">FAQ</a>
                <a href="#estimate">Request Estimate</a>
            </nav>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="container hero-inner">
                <h1>Building Florida's Tomorrow</h1>

                <p class="hero-text">
                    We're here for the owners, the builders, and the land we work on. Our Land.
                </p>

                <div class="hero-actions">
                    <a href="#estimate" class="btn btn-primary">Estimate</a>
                    <a href="#services" class="btn btn-secondary">Services</a>
                </div>
            </div>
        </section>

        <section class="services" id="services">
            <div class="container">
                <h2>Site Development Services</h2>

                <div class="service-grid">
                    <article class="service-card">
                        <h3>Land Clearing</h3>
                        <p>Clearing and site preparation for lots, driveways, pads, and small development projects.</p>

                        <ul class="service-list">
                            <li>Brush and vegetation removal</li>
                            <li>Lot and property clearing</li>
                            <li>Build-ready site preparation</li>
                        </ul>
                    </article>

                    <article class="service-card">
                        <h3>Excavation & Grading</h3>
                        <p>Excavation, rough grading, and finish grading for projects that need a solid foundation from the ground up.</p>

                        <ul class="service-list">
                            <li>Rough and final grading</li>
                            <li>Driveways and building pads</li>
                            <li>Drainage-conscious site shaping</li>
                        </ul>
                    </article>

                    <article class="service-card">
                        <h3>Drainage & Site Prep</h3>
                        <p>Practical site-prep work for Florida properties dealing with water flow, access, elevation, and soil conditions.</p>

                        <ul class="service-list">
                            <li>Swales and drainage prep</li>
                            <li>Access and staging areas</li>
                            <li>Residential and light commercial work</li>
                        </ul>
                    </article>
                </div>
            </div>
        </section>

        <section class="projects" id="projects">
            <div class="container">
                <h2>Project Types</h2>
                <p>Residential lots, small commercial sites, access roads, drainage prep, clearing, grading, and excavation support.</p>
            </div>
        </section>

        <section class="about" id="about">
            <div class="container">
                <h2>Built for Florida ground conditions.</h2>
                <p>
                    This demo company is positioned around practical site work: clearing land, shaping grades, preparing access, and helping projects move from raw property to usable ground.
                </p>
            </div>
        </section>

        <section class="faq" id="faq">
            <div class="container">
                <h2>Common Questions</h2>

                <details>
                    <summary>What areas do you serve?</summary>
                    <p>Service area copy will go here. For the demo, we can target Sarasota, Bradenton, Venice, North Port, and nearby Gulf Coast communities.</p>
                </details>

                <details>
                    <summary>Do you handle permits?</summary>
                    <p>Permit requirements depend on the project, property, and local jurisdiction. This section should be written carefully and not overpromise.</p>
                </details>

                <details>
                    <summary>Can you quote from photos?</summary>
                    <p>Photos can help start the conversation, but most site work needs a direct look at access, soil, drainage, and project scope.</p>
                </details>
            </div>
        </section>

        <section class="estimate" id="estimate">
            <div class="container estimate-inner">
                <div>
                    <h2>Request an estimate.</h2>
                    <p>Tell us what kind of site work you need and where the property is located.</p>
                </div>

                <form class="estimate-form" action="#" method="post">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name">

                    <label for="email">Email</label>
                    <input type="email" id="email" name="email">

                    <label for="service">Service needed</label>
                    <select id="service" name="service">
                        <option value="">Choose a service</option>
                        <option value="land-clearing">Land Clearing</option>
                        <option value="excavation-grading">Excavation & Grading</option>
                        <option value="drainage-site-prep">Drainage & Site Prep</option>
                    </select>

                    <label for="message">Project details</label>
                    <textarea id="message" name="message" rows="5"></textarea>

                    <button type="submit" class="btn btn-primary">Send Request</button>
                </form>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> Gulfline Site Works. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>