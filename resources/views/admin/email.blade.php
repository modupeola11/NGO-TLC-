@include('admin/partials/header')


<div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item active">TKP Dashboard</li>
                        </ol>


                        <style>
                                body {font-family: Arial, Helvetica, sans-serif;}
                                * {box-sizing: border-box;}

                                input[type=text], select, textarea {
                                width: 100%;
                                padding: 12px;
                                border: 1px solid #ccc;
                                border-radius: 4px;
                                box-sizing: border-box;
                                margin-top: 6px;
                                margin-bottom: 16px;
                                resize: vertical;
                                }

                                input[type=submit] {
                                background-color: #04AA6D;
                                color: white;
                                padding: 12px 20px;
                                border: none;
                                border-radius: 4px;
                                cursor: pointer;
                                }

                                input[type=submit]:hover {
                                background-color: #45a049;
                                }

                                .container {
                                border-radius: 5px;
                                background-color: #f2f2f2;
                                padding: 20px;
                                }
                                </style>
                                </head>
                                <body>

                                <h6>Email Messaging System for email Addresses</h6>

                                @if(session()->has('message'))
                                    <div class="alert alert-success">
                                        {{ session()->get('message') }}
                                    </div>
                                @endif

                                <div class="container">
                                <form action="/email" method="POST">
                                    @csrf
                                    <label for="fname">Subject</label>
                                    <input type="text" id="name" name="name" placeholder="Your name..">


                                    <label for="country">Email</label>
                                    <input type="text" id="email" name="email" placeholder="Your name..">

                                    <label for="subject">Message</label>
                                    <textarea id="subject" name="message" placeholder="Write something.." style="height:200px"></textarea>

                                    <input type="submit" value="Send" style="background-color: black; color: white">
                                </form>
                                </div>


                    </div>
                </main>

@include('admin/partials/footer')