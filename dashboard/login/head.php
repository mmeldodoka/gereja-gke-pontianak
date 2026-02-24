<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="img/bgc.png" type="image/x-icon">

    <!-- Bootstrap 4 CSS -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>

     
        
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
          
        }
        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .profile span{
            font-weight: 700;
            font-size: larger;
        }

        .profile img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
        }

        nav {
            display: flex;
            gap: 20px;
        }

        nav a {
           background-color:black;
           padding: 10px 17px;
           border-radius: 20px;
           color: white;
           margin-left: -0.5rem;
        
        }

        nav a:hover {
            color: #ffffff;
        }

        .main-title {
            font-size: 2em;
            margin: 40px 0 20px;
            color: #ffffff;
            margin-top: 5rem;
        }
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 30px;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background-color: white; /* Slightly transparent background */
            backdrop-filter: blur(5px); /* Adds a blur effect to the background */
            z-index: 1000; /* Ensures header stays on top */
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1); /* Subtle shadow */
            margin-bottom: 1rem;
          
        }
        .form-box {
            background: rgba(255, 255, 255, 0.70);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }
        
        .btn-primary {
            background-color: #2E86DE;
            border: none;
            padding: 10px 30px;
        }
        
        .btn-primary:hover {
            background-color: #2476C7;
        }
        
        h1 {
            font-weight: 700;
            margin-bottom: 30px;
        }
        
        .form-control {
            padding: 12px;
            border-radius: 8px;
        }
        .navbar{
            position: fixed;
            display: flex;
            width: 100%;
            color: white;

        }
        .navbar-collapse a{
            color: white;

        }
        .row{
         
            width: 100%;
            display: flex;
            justify-content: flex-end;
        
        }
        .btn-dia{
            display: flex;
            justify-content: flex-end;
            margin-top: 2rem;
        }
        .about{
            display: flex;
            flex-direction: column;
            width: 100%;
            justify-content: center;
            align-items: center;
            margin-top: 1rem ;
            text-align: center;
            margin-bottom: 3rem;
        }
        .form-nya{
         display: flex;
         justify-content: center;
         align-items: center;
         margin-top: 5rem;
      
      
        }
        .form-box{
         font-size: small;
        }
        .butunn{
         margin-top: 2rem;
         display: flex;
         flex-direction: column;
         justify-content: center;
         align-items: center;
         margin-top: 3rem;
        }
        .butunn2{
         margin-top: 1rem;
         display: flex;
         flex-direction: column;
         justify-content: center;
         align-items: center;
        
        }
             @media (max-width: 600px) {
                .tampil_awal{
                    
                    border-radius: 10px;
                    padding: 1rem 1rem;
                    margin-left: 0.4rem;
                    color: black;
                    background-color: rgba(255, 255, 255, 0.66);
                }
                .tampil_awal small{
                    
                
                    color: black;
                    font-size: 18px;
                   
                }
            .about2{
            display: flex;
            flex-direction: column;
            width: 100%;
            justify-content: center;
            align-items: center;
            margin-top: 1rem ;
            text-align: center;
            margin-bottom: 3rem;
            }
            .img-box{
               margin-top: 2rem;
            }
            .pesan{
               display: none;
            }

            .bantuan{
                font-size: 0.7rem;
               
                
            }
           }

           .judul-2{
            display: flex;
            flex-direction: column;
            gap: 0;
           

           }
           .but{
            margin-top: -2rem;
           }

    </style>
    <!-- Bootstrap 4 JavaScript dan dependencies -->
<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
    AOS.init();
  </script>
</head>