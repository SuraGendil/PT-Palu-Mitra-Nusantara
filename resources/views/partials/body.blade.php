<!doctype html>
<html lang="en">

    <head>
        <base href="/public">

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="author" content="Untree.co">
        <link rel="shortcut icon" href="{{asset('assets/images/logo-kotak.png')}}">

        <meta name="description" content="" />
        <meta name="keywords" content="bootstrap, bootstrap5" />

        <link rel="preconnect" href="{{asset('https://fonts.googleapis.com')}}">
        <link rel="preconnect" href="{{asset('https://fonts.gstatic.com')}}" crossorigin>
        <link href="{{asset('https://fonts.googleapis.com/css2?family=Work+Sans:wght@400;500;600;700&display=swap')}}" rel="stylesheet">


        <link rel="stylesheet" href="{{asset('fonts/icomoon/style.css')}}">
        <link rel="stylesheet" href="{{asset('fonts/flaticon/font/flaticon.css')}}">

        <link rel="stylesheet" href="{{asset('css/tiny-slider.css')}}">
        <link rel="stylesheet" href="{{asset('css/aos.css')}}">
        <link rel="stylesheet" href="{{asset('css/style.css')}}">

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


        <title>Property &mdash; Palu Nusantara</title>
    </head>

    <body>

        <div class="site-mobile-menu site-navbar-target">
            <div class="site-mobile-menu-header">
                <div class="site-mobile-menu-close">
                    <span class="icofont-close js-menu-toggle"></span>
                </div>
            </div>
            <div class="site-mobile-menu-body"></div>
        </div>

        <nav class="site-nav">
            <div class="container">
                <div class="menu-bg-wrap">
                    <div class="site-navigation">
                        <a href="/" class="logo m-0 float-start">Palu Nusantara</a>

                        <ul class="js-clone-nav d-none d-lg-inline-block text-start site-menu float-end">
                            <li><a href="/">Home</a></li>
                            <li>
                                <a href="/property">Properties</a>
                            </li>
                            <li><a href="services">Services</a></li>
                            <li><a href="about">About</a></li>
                            <li><a href="contact">Contact Us</a></li>
                            <li><a href="/auth">Login</a></li>
                        </ul>

                        <a href="#"
                            class="burger light me-auto float-end mt-1 site-menu-toggle js-menu-toggle d-inline-block d-lg-none"
                            data-toggle="collapse" data-target="#main-navbar">
                            <span></span>
                        </a>

                    </div>
                </div>
            </div>
        </nav>

        @yield('body_section')

        <!-- Preloader -->
        <div id="overlayer"></div>
        <div class="loader">
            <div class="spinner-border" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>

        <div id="chatButton" class="chat-button">
            <button class="btn btn-primary">Chat</button>
        </div>
        
        <div id="chatBox" class="chat-box">
            <div class="chat-header">
                <h5>Chat with us</h5>
                <button id="closeChat" class="btn btn-sm btn-secondary">X</button>
            </div>
            <div class="chat-body">
                <div id="chatMessages" class="chat-messages"></div>
            </div>
            <div class="chat-footer">
                <input type="text" id="chatInput" class="form-control" placeholder="Type your message">
                <button id="sendChat" class="btn btn-primary">Send</button>
            </div>
        </div>




        <script src="js/bootstrap.bundle.min.js"></script>
        <script src="js/tiny-slider.js"></script>
        <script src="js/aos.js"></script>
        <script src="js/navbar.js"></script>
        <script src="js/counter.js"></script>
        <script src="js/custom.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const chatButton = document.getElementById('chatButton');
                const chatBox = document.getElementById('chatBox');
                const closeChat = document.getElementById('closeChat');
                const sendChat = document.getElementById('sendChat');
                const chatInput = document.getElementById('chatInput');
                const chatMessages = document.getElementById('chatMessages');
        
                chatButton.addEventListener('click', function() {
                    chatBox.style.display = 'flex';
                });
        
                closeChat.addEventListener('click', function() {
                    chatBox.style.display = 'none';
                });
        
                sendChat.addEventListener('click', function() {
                    const message = chatInput.value.trim();
                    if (message !== '') {
                        const messageElement = document.createElement('div');
                        messageElement.textContent = message;
                        messageElement.className = 'user-message';
                        chatMessages.appendChild(messageElement);
                        chatInput.value = '';
                        chatMessages.scrollTop = chatMessages.scrollHeight;
                    }
                });
        
                chatInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        sendChat.click();
                    }
                });
            });
        </script>
        
        <script>
            var ctx = document.getElementById('propertyChart').getContext('2d');
            var propertyChart = new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: ['Buy Properties', 'Sell Properties', 'All Properties', 'Agents'],
                    datasets: [{
                        data: [3298, 2181, 9316, 7191],
                        backgroundColor: ['#ff9999', '#66b3ff', '#99ff99', '#ffcc99'],
                    }]
                },
                options: {
                    title: {
                        display: true,
                        text: '# of Properties and Agents'
                    }
                }
            });
        </script>
    </body>
</html>