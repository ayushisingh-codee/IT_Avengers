<!DOCTYPE html>
<html lang="en">
<head>
    <link
  href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
  rel="stylesheet"
/>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Event Hub</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #333;
            overflow-x: hidden;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 5%;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            animation: slideDown 0.5s ease;
        }

        @keyframes slideDown {
            from { transform: translateY(-100%); }
            to { transform: translateY(0); }
        }

        .nav-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1400px;
            margin: 0 auto;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: bold;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
        }

        .nav-links a {
            color: #333;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: width 0.3s ease;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .hero {
            margin-top: 80px;
            padding: 5rem 5%;
            text-align: center;
            color: white;
        }

        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            animation: fadeInUp 1s ease;
        }

        .hero p {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            animation: fadeInUp 1s ease 0.2s backwards;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .cta-btn {
            background: white;
            color: #667eea;
            padding: 1rem 3rem;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            animation: fadeInUp 1s ease 0.4s backwards;
        }

        .cta-btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 3rem 5%;
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: white;
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: white;
            border-radius: 2px;
        }

        .events-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 2rem;
            margin-bottom: 4rem;
        }

        .event-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            cursor: pointer;
            animation: fadeIn 0.6s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }

        .event-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
        }

        .event-image {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
            position: relative;
            overflow: hidden;
        }

        .event-image::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.3) 0%, transparent 70%);
            animation: shimmer 3s infinite;
        }

        @keyframes shimmer {
            0%, 100% { transform: translate(-50%, -50%); }
            50% { transform: translate(50%, 50%); }
        }

        .event-content {
            padding: 1.5rem;
        }

        .event-date {
            color: #667eea;
            font-weight: bold;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .event-title {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            color: #333;
        }

        .event-description {
            color: #666;
            line-height: 1.6;
            margin-bottom: 1rem;
        }

        .event-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1rem;
            border-top: 1px solid #eee;
        }

        .event-location {
            color: #999;
            font-size: 0.9rem;
        }

        .register-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 0.6rem 1.5rem;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .register-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        .categories {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 3rem;
            flex-wrap: wrap;
        }

        .category-btn {
            background: rgba(255, 255, 255, 0.9);
            color: #667eea;
            padding: 0.8rem 2rem;
            border: 2px solid transparent;
            border-radius: 30px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .category-btn:hover,
        .category-btn.active {
            background: white;
            border-color: white;
            transform: translateY(-3px);
            box-shadow: 0 5px 20px rgba(255, 255, 255, 0.3);
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin: 4rem 0;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 2rem;
            border-radius: 15px;
            text-align: center;
            animation: countUp 2s ease;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: bold;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stat-label {
            color: #666;
            margin-top: 0.5rem;
            font-size: 1.1rem;
        }

        footer {
            background: rgba(0, 0, 0, 0.3);
            color: white;
            text-align: center;
            padding: 2rem;
            margin-top: 4rem;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: white;
            padding: 3rem;
            border-radius: 20px;
            max-width: 500px;
            width: 90%;
            animation: modalSlide 0.3s ease;
        }

        @keyframes modalSlide {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .modal h2 {
            color: #667eea;
            margin-bottom: 1.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
            font-weight: 500;
        }

        .form-group input {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #eee;
            border-radius: 10px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus {
            outline: none;
            border-color: #667eea;
        }

        .close-btn {
            float: right;
            font-size: 2rem;
            cursor: pointer;
            color: #999;
            line-height: 1;
        }

        .close-btn:hover {
            color: #333;
        }

        @media (max-width: 768px) {
            .hero h1 { font-size: 2rem; }
            .nav-links { display: none; }
            .events-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-content">
            <div class="logo">🎓 EventHub</div>
            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#events">Events</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
        </div>
    </nav>
    <div class="container mt-5">
  <h2 class="text-center mb-4"> Upcoming Events</h2>
  <div id="calendar" class="row"></div>
</div>

    <section class="hero">
        <h1>Discover Amazing College Events</h1>
        <p>Join workshops, seminars, cultural fests, and more!</p>
        <button class="cta-btn" onclick="scrollToEvents()">Explore Events</button>
    </section>

    <div class="container">
        <div class="stats">
            <div class="stat-card">
                <div class="stat-number">150+</div>
                <div class="stat-label">Events</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">5000+</div>
                <div class="stat-label">Students</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">50+</div>
                <div class="stat-label">Clubs</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">100%</div>
                <div class="stat-label">Fun</div>
            </div>
        </div>

        <h2 class="section-title" id="events">Upcoming Events</h2>
        
        <div class="categories">
            <button class="category-btn active" onclick="filterEvents('all')">All Events</button>
            <button class="category-btn" onclick="filterEvents('technical')">Technical</button>
            <button class="category-btn" onclick="filterEvents('cultural')">Cultural</button>
            <button class="category-btn" onclick="filterEvents('sports')">Sports</button>
            <button class="category-btn" onclick="filterEvents('workshop')">Workshops</button>
        </div>

        <div class="events-grid" id="eventsGrid"></div>
    </div>


    <div class="modal" id="registerModal">
        <div class="modal-content">
            <span class="close-btn" onclick="closeModal()">&times;</span>
            <h2>Register for Event</h2>
            <form onsubmit="submitRegistration(event)">
                <div class="form-group">
                    <label>FullName</label>
                    <input type="text" required placeholder="Enter your name" name="sname">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" required placeholder="your.email@college.edu" name="mail">
                </div>
                <div class="form-group">
                    <label>StudentID</label>
                    <input type="text" required placeholder="Enter your student ID" name="ID">
                </div>
                <button type="submit" class="cta-btn" style="width: 100%;" name="sb">Complete Registration</button>
            </form>
            <?php
            $con=mysqli_connect('localhost','root','','studentdata');
			
		
            if(isset($_POST['sb']))
            {
                $FullName=$_POST['sname'];
                $Email=$_POST['mail'];
                $StudentID=$_POST['ID'];

                $query="INSERT INTO Student(sname,email,student_id)
                values('$name','$email','$studentid')";

                $run=mysqli_query($con,$query);
				
            }
            ?>
        </div>
    </div>
    <section id="about" class="container">
        <h2 class="section-title">About Us</h2>
        <p>
            <strong>College Event Hub</strong> is your ultimate platform for discovering, exploring, and participating 
            in campus events. We make it effortless for students to stay connected with every activity—from
            technical workshops and cultural fests to sports tournaments and social gatherings.
        </p>
        <p>
            Our mission is to inspire collaboration, innovation, and excitement among students by bringing all
            event updates to one place. We believe that every event is an opportunity to learn, grow, and make
            memories that last a lifetime.
        </p>
        <p>
            Built by passionate students and powered by creativity, College Event Hub strives to make your 
            campus life vibrant, inclusive, and fun! 🎉
        </p>
    </section>
        <footer>
        <p>&copy; 2025 College Event Hub. All rights reserved.</p>
        <p>Making campus life more exciting, one event at a time! 🎉</p>
    </footer>
	 <section id="contact" class="container">
<h2 class="section-title">Contact Us</h2>
<h3><b>Email:-  230236@kit.ac.in</b></h3>
<h3><b> Mobile No.:-7307415976</b></h3>
  </section>

    <script>
        const events = [
            {
                id: 1,
                title: "TechFest 2025",
                date: "Nov 15, 2025",
                location: "Main Auditorium",
                description: "Annual technical festival featuring hackathons, coding competitions, and tech talks from industry experts.",
                category: "technical",
                icon: "💻"
            },
            {
                id: 2,
                title: "Cultural Night",
                date: "Nov 20, 2025",
                location: "Open Amphitheater",
                description: "Celebrate diversity with music, dance, drama performances, and cultural exhibitions from around the world.",
                category: "cultural",
                icon: "🎭"
            },
            {
                id: 3,
                title: "AI/ML Workshop",
                date: "Nov 18, 2025",
                location: "Computer Lab",
                description: "Hands-on workshop on Machine Learning and AI fundamentals. Build your first neural network!",
                category: "workshop",
                icon: "🤖"
            },
            {
                id: 4,
                title: "Inter-College Sports Meet",
                date: "Nov 22, 2025",
                location: "Sports Complex",
                description: "Compete in basketball, football, athletics, and more. Show your college spirit and athletic prowess!",
                category: "sports",
                icon: "⚽"
            },
            {
                id: 5,
                title: "Startup Pitch Competition",
                date: "Nov 25, 2025",
                location: "Innovation Center",
                description: "Present your startup ideas to investors and mentors. Win funding and mentorship opportunities!",
                category: "technical",
                icon: "🚀"
            },
            {
                id: 6,
                title: "Photography Exhibition",
                date: "Nov 28, 2025",
                location: "Art Gallery",
                description: "Showcase your photography skills. Categories include nature, portrait, and abstract photography.",
                category: "cultural",
                icon: "📷"
            },
            {
                id: 7,
                title: "Web Development Bootcamp",
                date: "Dec 2, 2025",
                location: "Online & Offline",
                description: "Learn modern web development with React, Node.js, and deployment strategies in this intensive bootcamp.",
                category: "workshop",
                icon: "🌐"
            },
            {
                id: 8,
                title: "Marathon for Charity",
                date: "Dec 5, 2025",
                location: "Campus Grounds",
                description: "Run for a cause! All proceeds go to local charities. 5K and 10K options available.",
                category: "sports",
                icon: "🏃"
            },
            {
                id: 9,
                title: "Music Festival",
                date: "Dec 8, 2025",
                location: "Main Ground",
                description: "Rock, pop, classical - all genres welcome! Battle of the bands and live performances.",
                category: "cultural",
                icon: "🎸"
            }
        ];

        let currentFilter = 'all';

        function renderEvents() {
            const grid = document.getElementById('eventsGrid');
            const filteredEvents = currentFilter === 'all' 
                ? events 
                : events.filter(e => e.category === currentFilter);
            
            grid.innerHTML = filteredEvents.map(event => `
                <div class="event-card">
                    <div class="event-image" style="background: linear-gradient(135deg, ${getRandomGradient()})">
                        ${event.icon}
                    </div>
                    <div class="event-content">
                        <div class="event-date">📅 ${event.date}</div>
                        <h3 class="event-title">${event.title}</h3>
                        <p class="event-description">${event.description}</p>
                        <div class="event-footer">
                            <span class="event-location">📍 ${event.location}</span>
                            <button class="register-btn" onclick="openModal('${event.title}')">Register</button>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        function getRandomGradient() {
            const gradients = [
                '#f093fb 0%, #f5576c 100%',
                '#4facfe 0%, #00f2fe 100%',
                '#43e97b 0%, #38f9d7 100%',
                '#fa709a 0%, #fee140 100%',
                '#30cfd0 0%, #330867 100%',
                '#a8edea 0%, #fed6e3 100%'
            ];
            return gradients[Math.floor(Math.random() * gradients.length)];
        }

        function filterEvents(category) {
            currentFilter = category;
            document.querySelectorAll('.category-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');
            renderEvents();
        }

        function openModal(eventTitle) {
            document.getElementById('registerModal').style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('registerModal').style.display = 'none';
        }

        function submitRegistration(e) {
            e.preventDefault();
            alert('Registration successful! Check your email for confirmation. 🎉');
            closeModal();
            e.target.reset();
        }

        function scrollToEvents() {
            document.getElementById('events').scrollIntoView({ behavior: 'smooth' });
        }

        window.onclick = function(e) {
            const modal = document.getElementById('registerModal');
            if (e.target === modal) {
                closeModal();
            }
        }

        renderEvents();
    </script>
    
</body>

</html>