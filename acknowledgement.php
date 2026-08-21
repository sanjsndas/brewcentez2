<?php

$data = implode("\n", $_POST);

$domain = $_SERVER['HTTP_HOST'];
$to = "lead@".$domain; 
$subject = "Lead";
$message = $data;
$headers = "From: sender@".$domain;

if(mail($to, $subject, $message, $headers)) {
    //echo "Письмо успешно отправлено!";
}

?>


<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Brewcentez . Your request has been accepted!</title>
        <meta property="og:title" content="Brewcentez . Your request has been accepted!" />
        <meta property="og:image" content="icon.png"/>
        
        <meta property="og:description" content="Brewcentez . Your request has been accepted!">
        <meta name="description" content="Brewcentez . Your request has been accepted!">
  

        <link rel="shortcut icon" href="icon.png" type="image/x-icon">
        <link href='https://fonts.googleapis.com/css2?family=Red+Hat+Display:ital,wght@0,300..900;1,300..900&display=swap' rel="stylesheet">
        <link href='https://fonts.googleapis.com/css2?family=Fuzzy+Bubbles:wght@400;700&display=swap' rel="stylesheet">

        <style>

        body{
        font-family: 'Red Hat Display', sans-serif !important;
        direction: ltr;
        font-size: 1em;
        line-height: 1.3;
        margin: 0;
        padding: 0;
        overflow-x: hidden;
        box-sizing: border-box;
        }

        :root {
   --grey: #bcbcbc;
   --grey-dark: #403f3f;
   --blue: #00aebe;
   --lemon: #e6e846;

   --bcg-1: #26ebe8;
   --bcg-2:  #fa4d98;
   --bcg-3: #ef3ed1;

  --text-1: #302d2d;
  --text-2: #1e211f;
  --text-3: #1b161b;

  --bcg: var(--bcg-2);
  --text: var(--text-2);
  }
        
button {
white-space: normal;
width: fit-content;
max-width: 90%;  
white-space: normal; 
word-break: break-word; 
text-align: center;
}     
a {
text-decoration: none;
}
img {
max-width: 100%;
height: auto;
margin: auto;
  }
ul {
padding-left: 0;
padding-right: 0;
list-style: inside;
}
.wrap-margin{
  padding: 0;
  margin: 0 auto;
  box-sizing: border-box;
  }
.wrap-padding{
 padding: 119px 24px;
}

.cube-container {
  background-color: var(--text-2);
  background-image: linear-gradient(
    32deg,
    rgba(8, 8, 8, 0.74) 30px,
    transparent
  );
  background-size: 60px 60px;
  background-position: -5px -5px;
}

.cube-container-color {
  background-color: var(--bcg-2);
  background-image: linear-gradient(
    32deg,
    rgba(8, 8, 8, 0.74) 30px,
    transparent
  );
  background-size: 60px 60px;
  background-position: -5px -5px;
}
.header-container {
  position: relative;
  background: url('static/images/photos_xa0.jpg') no-repeat center/cover;
  color: #fff;
  z-index: 1;
  overflow: hidden;
}
.header-container::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgb(0 0 0 / 66%);
}
.header-container > * {
  position: relative;
}
.header-menu-box {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 27px;
  background-color: rgba(0,0,0,0.6);
}
.top-header-title {
  display: flex;
  align-items: center;
  gap: 14px;
  color: #fff;
}
.top-header-title img {
  width: 50px;
  height: auto;
}

.top-menu {
  display: none;
  background: none;
  color: #fff;
  border: none;
  font-size: 36px;
  cursor: pointer;
}
.top-menu-list {
  display: flex;
  gap: 20px;
}

.top-menu-list a {
  color: #fff;
  text-decoration: none;
  position: relative;
}
.top-menu-list a:hover {
  text-decoration: underline;
}
.head-container{
  display: flex;
  justify-content: center;
}
.head-text-btn {
  position: relative;
  border: 24px solid rgb(255 255 255 / 23%);
  max-width: 400px;
}

.head-text-btn h2{
  position: relative;
  left: -100px;
  color: var(--bcg-2);
  text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.6);
}

.mobile-menu {
  display: none;
  position: fixed;
  top: 0;
  right: 0;
  width: 30%;
  height: fit-content;
  margin: 14px;
  border-radius: 25px;
  background: #fff;
  box-shadow: -2px 0 10px rgba(0,0,0,0.3);
  padding: 2rem;
  transform: translateX(100%);
  transition: transform 0.3s ease;
  z-index: 1000;
}
.mobile-menu.active {
  transform: translateX(0);
}

.mobile-menu.active {
  display: block;
}
.burger {
  font-size: 21px;
  cursor: pointer;
}
.mobile-menu ul{
  text-align: center;
}
.mobile-menu ul li{
  padding: 14px 0;
}
.mobile-menu ul li a{
  color: var(--text-2);
  font-size: 21px;
  text-transform: uppercase;
  transition: color 0.5s ease;
}
.mobile-menu ul li a:hover{
color: var(--bcg-2);
}
.close {
  font-size: 46px;
  cursor: pointer;
  position: absolute;
  top: 1rem;
  right: 1rem;
  color: var(--bcg-2);
}

.header-btn{
  margin: 49px 0;
  position: absolute;
}
.about-container {
  padding: 57px 24px;
  color: #ccc;
}


.about-box {
  display: flex;
  flex-direction: row;
  gap: 37px;
  align-items: center;
  flex-wrap: wrap;
}
.about-images {
  display: flex;
  flex-direction: column;
  gap: 0;
  flex: 1;
}
.about-images img {
  max-width: 586px;
  height: 231px;
  display: block;
  object-fit: cover;
  margin: 0;
  padding: 0;
}

.about-content {
  flex: 1;
  display: flex;
  flex-direction: column;
  gap: 24px;
}

.about-title {
  color: var(--bcg-2);
  font-size: 29px;
  text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.6);
  transition: color 0.3s ease, text-shadow 0.3s ease;
}

.about-title:hover {
  color: #fff;
  text-shadow: 4px 4px 10px rgba(255, 64, 129, 0.6);
}

.about-text {
  color: #bbb;
  font-size: 20px;
}
.main-container {
  background-color: var(--text-2);
  color: #d3d3d3; 
  position: relative;
  overflow: hidden;
  padding: 37px 14px;
  display: flex;
  justify-content: center;
}
.main-img-text {
  overflow: hidden; 
}

.float-img {
  float: right; 
  margin: 0 24px 24px;
  max-width: 50%; 
  height: auto;
  shape-margin: 1em;
  box-shadow: #ffffff40 5px 5px, #ffffff1c 10px 10px;
}


.main-box {
  display: flex;
  flex-wrap: wrap;
  max-width: 1200px;
  width: 100%;
  align-items: center;
  justify-content: space-between;
  gap: 27px;
}

.main-container::before,
.main-container::after {
  content: '';
  position: absolute;
  border: 24px solid rgba(255, 255, 255, 0.3);
  opacity: 0.15;
  z-index: 0;
}


.main-container::before {
  width: 586px;
  height: 586px;
  top: 10%;
  left: 10%;
}
.main-container::after {
  width: 344px;
  height: 344px;
  bottom: 10%;
  right: 15%;
}
.main-container .square-extra {
  content: '';
  position: absolute;
  width: 367px;
  height: 367px;
  border: 20px solid rgba(255, 255, 255, 0.3);
  opacity: 0.15;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  z-index: 0;
}
.main-img {
  overflow: hidden;
}
.main-img img {
  float: left;
  width: 343px;
  height: auto;
  margin-right: 20px;
  margin-bottom: 14px;
  shape-outside: margin-box;
  border-radius: 25px;

}
.main-img img:hover {
  transform: scale(1.03);
}

.main-text h2 {
  color: var(--bcg-2);
  text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.7);
  font-size: 46px;
  margin-bottom: 20px;
}
.main-content {
  font-size: 20px;
  margin-bottom: 24px;
}
.main-content li {
   margin: 0 25px;
  list-style: disc !important;
}
.main-content li::marker {
  color: #bbb;
}
.price-text {
  font-size: 46px;
  font-weight: 600;
  color: #fff;
  text-align: center;
  margin: 27px;
  padding: 20px;
  border: 1px solid #ffffff36;
  box-shadow: rgba(255, 255, 255, 0.3) 5px 5px, #ffffff1c 10px 10px;
}
.stats-section {
  padding: 57px 20px;
  text-align: center;
}

.stats-container {
  display: flex;
  flex-wrap: wrap;
  gap: 25px;
  max-width: 1200px;
  margin: 0 auto;
  align-items: center;
    justify-items: center;
    justify-content: center;
}
.list-st li {
  margin: 0 25px;
  list-style: disc !important;
}
.stat-item h3 {
  font-size: 20px;
  margin-bottom: 14px;
  color: white;
}

.stat-item .count {
  font-size: 29px;
  font-weight:600;
  color: var(--bcg-2);
}
.team-section {
  padding: 57px 20px;
  background: var(--text-2);
  text-align: center;
}

.team-title {
  font-size: 18px;
  margin-bottom: 27px;
  color: var(--bcg-2);
}

.team-container {
  display: flex;
  justify-content: center;
  gap: 20px;
  flex-wrap: wrap;
}

.team-member {
  position: relative;
  overflow: hidden;
  width: 236px;
  height: 344px;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
}

.team-member img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
  transition: transform 0.5s ease;
}

.team-member:hover img {
  transform: scale(1.05);
}

.overlay {
  position: absolute;
  inset: 0;
  background: rgba(0, 0, 0, 0.65);
  color: #fff;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  opacity: 0;
  transition: opacity 0.4s ease;
  padding: 20px;
  margin: 20px;
}

.team-member:hover .overlay {
  opacity: 1;
}

.name {
  font-size: 21px;
  font-weight: 600;
}

.role {
  font-size: 18px;
  margin-top: 14px;
  color: var(--bcg-2);
}
.services-section {
  background-color: var(--text-2);
  color: #fff;
  padding: 57px 20px;
  text-align: center;
}
.section-subtitle {
  font-size: 18px;
  color:  var(--bcg-2);
  margin-bottom: 14px;
}
.section-title {
  font-size: 29px;
  margin-bottom: 37px;
  color: #fff;
}
.services-grid {
  display: grid;
  justify-content: center;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 27px;
}
.service-card {
  border-bottom: 3px solid transparent;
  padding: 30px 20px;
  background-color: #47464654;
  transition: border-color 0.3s ease, transform 0.3s ease;
}
.service-card:hover {
  border-color: var(--bcg-2);
  transform: translateY(-5px);
}
.service-card p {
  margin: 0;
  font-size: 20px;
}
.service-card svg{
  color: var(--bcg-2);
  width: 50px;
}
.gallery-container{
    background-color: var(--text-2);
  }
.gallery {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      grid-template-rows: repeat(2, 200px);
      gap: 14px;
      padding: 24px;
      max-width: 1200px;
      margin: auto;
    }

    .gallery img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      cursor: pointer;
      border-radius: 25px;
      transition: transform 0.3s;
    }

    .gallery img:hover {
      transform: scale(1.03);
    }

    .big-left {
      grid-row: 1 / 3;
      grid-column: 1 / 2;
    }

    .big-right {
      grid-row: 1 / 3;
      grid-column: 4 / 5;
    }

    .modal {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.8);
      display: none;
      align-items: center;
      justify-content: center;
      z-index: 1000;
    }

    .modal img {
      max-width: 90%;
      max-height: 80vh;
      border-radius: 25px;
    }

    .close-btn {
      position: absolute;
      top: 20px;
      right: 27px;
      color: #fff;
      font-size: 21px;
      background: none;
      border: none;
      cursor: pointer;
    }

.tarif-section{
  background-color: var(--bcg-2); 
}
.tarif-container {
  display: flex;
  align-items: center;
  justify-content: center;
}
.tarif-cards {
  display: flex;
  justify-content: space-evenly;
  align-items: center;
  flex-wrap: wrap;
  gap: 27px;
}
.tarif-card_box {
  width: 343px;
  height: auto;
  border-radius: 25px;
  background: linear-gradient(170deg, rgba(58, 56, 56, 0.623) 0%, rgb(31, 31, 31) 100%);
  position: relative;
  box-shadow: 0 25px 50px rgba(0,0,0,0.55);
  cursor: pointer;
  transition: all .3s;
}

.tarif-card_box:hover {
  transform: scale(0.9);
}

.tarif-card_box span {
  position: absolute;
  overflow: hidden;
  width: 130px;
  height: 130px;
  top: -10px;
  left: -10px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.tarif-card_box span::before {
  content: attr(data-price);
  position: absolute;
  width: 150%;
  height: 40px;
  background-image: linear-gradient(45deg, var(--bcg-2) 0%, var(--text-2)  51%, var(--bcg-2)  100%);
  transform: rotate(-45deg) translateY(-20px);
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  font-weight: 600;
  letter-spacing: 0.1em;
  text-transform: uppercase;
  box-shadow: 0 5px 10px rgba(0,0,0,0.23);
}

.tarif-card_box span::after {
  content: '';
  position: absolute;
  width: 10px;
  bottom: 0;
  left: 0;
  height: 10px;
  z-index: -1;
  box-shadow: 140px -140px #cc3f47;
  background-image: linear-gradient(45deg, #FF512F 0%, #F09819  51%, #FF512F  100%);
}


.tarif-card {
  background: #fff;
  border-radius: 25px;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
  padding: 24px;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
}
.tarif-card:hover {
  box-shadow: 0 12px 32px rgba(0, 0, 0, 0.15);
}

.tarif-text-top {
  margin-bottom: 20px;
}

.price-tarif {
  font-size: 29px;
  font-weight: 600;
  color: #2c2c2c;
  margin-bottom: 14px;
}

.name-tarif {
  font-size: 18px;
  font-weight: 600;
  margin-top: 37px;
  color: #555;
  text-align: center;
}

.tarif-service {
  margin: 27px 0;
}

.tarif-service p {
  font-size: 18px;
  color: #666;
  margin: 6px 0;
  border-bottom: 1px solid #80808030;
}

.tarif-btn {
  display: inline-block;
  padding: 14px 24px;
  border-radius: 25px;
  font-size: 18px;
  font-weight: 600;
  text-decoration: none;
  color: #fff;
  transition: background-color 0.3s ease, transform 0.3s ease;
  margin-top: auto;
}

.form-cont-flex{
  display: flex;
  flex-direction: row;
}
.form-section{
  flex: 2;
  padding: 50px 14px;
}
.form {
  color: white;
  padding: 37px;
  display: flex;
  flex-direction: column;
  align-items: center;
}


.input-form_layoutgroup,
.textarea-form_layoutgroup {
  width: 100%;
  margin-bottom: 24px;
  height: 49px;
  border-radius: 1px;
  border: 1px solid gray;
  background-color: inherit;
  padding: 14px;
  color: #fff;
  outline: none;
}

.input-form_layoutgroup:focus,
.textarea-form_layoutgroup:focus {
  border: 1px solid var(--bcg-2);
  outline: none;
}
.form-contact-wrap{
background-color: var(--text-2);
}
.contact-section {
  color: #ddd;
  flex: 1;
  padding: 24px 0;
}

.contact-container {
  max-width: 1200px;
  margin: 0 auto;
}

.contact-title {
  font-size: 29px;
  color: var(--bcg-2);
  text-align: center;
  margin-bottom: 37px;
  text-shadow: 1px 1px 3px #000;
}

.contact-items {
  display: flex;
  flex-wrap: wrap;
  justify-content: flex-start;
  gap: 27px;
  justify-content: center;
}

.contact-i {
  display: flex;
  align-items: center;
  gap: 20px;
  padding: 20px 24px;
  border-radius: 25px;
  transition: background 0.3s;
}

.contact-i svg {
  width: 50px;
  height: 50px;
  flex-shrink: 0;
  padding: 14px;
  border-radius: 50%;
  background-color: #444;
  fill: var(--bcg-2);
  transition: transform 0.3s ease;
}

.contact-i:hover svg {
  transform: scale(1.1);
  fill: var(--bcg-2); 
}

.contact-i a,
.contact-i p {
  font-size: 18px;
  color: #ddd;
  text-decoration: none;
  word-break: break-all;
}

.contact-i a:hover {
  text-decoration: underline;
}

.input[type="checkbox"] {
  display: none;
}

.custom-checkbox {
  display: inline-block;
  width: 20px;
  height: 20px;
  border: 2px solid white;
  border-radius: 4px;
  position: relative;
  cursor: pointer;
  margin: 0 14px;
}

.custom-checkbox::after {
  content: "";
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  width: 10px;
  height: 10px;
  background-color: white;
  border-radius: 2px;
  opacity: 0;
}

.input[type="checkbox"]:checked + .custom-checkbox::after {
  opacity: 1;
}
.form-check{
  display: flex;
}
.form-check a{
  color: white;
}
.btn-form{
  margin-top: 20px;
  text-align: center;
}
.footer-section {
  background-color: var(--text-2); 
  color: #fff;           
  padding: 57px 14px;
}

.footer-container {
  max-width: 1200px;
  margin: 0 auto;
}
.footer-copy{
  border-top: 1px solid #494646;
  padding-top: 14px;
  color: grey;
  font-size: 16px;
}
.footer-menu {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 27px;
}

.bottom-logo {
  display: flex;
  align-items: center;
  gap: 14px;
}
.bottom-logo img {
  width: 50px;
  height: auto;
}
.bottom-logo p {
  font-size: 18px;
  font-weight: 600;
  margin: 0;
  color: #fff;
}

.footer-menu-container {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 20px;
}

.footer-menu-container a {
  color: #fff;
  text-decoration: none;
  font-size: 18px;
  transition: color 0.3s ease;
}

.footer-menu-container a:hover {
  color: var(--bcg-2); 
}

.privacy-wrap p{
  word-break: break-all;
}





@media screen and (min-width: 480px) {
  .wrap-margin{
    max-width: 480px;
  }
    }
@media screen and (min-width: 768px) {
  .wrap-margin{
    max-width: 768px;
  }
    }
@media screen and (min-width: 1200px) {
  .wrap-margin{
    max-width: 1200px;
  }
    }

@media (max-width: 1200px){
.contact-i svg{
  width: 20px;
  height: 20px;
}
    }



@media (max-width: 1000px) {
  .form-cont-flex{
    flex-direction: column;
  }
  .contact-items{
    justify-content: center;
  }
}


@media (max-width: 768px) {
  .team-member img {
  transform: scale(1.05);
}


.team-member .overlay {
  opacity: 1;
}

  .main-text h2{
    font-size: 26px;
  }
  .price-text{
    font-size: 26px;
  }
  .mobile-menu{
    width: 60%;
  }
  .about-box {
    flex-direction: column;
    gap: 20px;
  }

  .about-title {
    font-size: 29px;
    text-align: center;
  }

  .about-text {
    text-align: center;
  }
.head-text-btn h2{
  left: 0;
}
.main-box {
    flex-direction: column;
    align-items: center;
  }

  .main-img,
  .main-title {
    width: 100%;
    text-align: center;
  }

  .main-title h2 {
    font-size: 29px;
  }
  .main-content {
    font-size: 18px;
  }
  .float-img{
    float: none;
    margin: 10px;
    max-width: 100%;
  }
  .team-member {
    width: 90%;
    max-width: 350px;
    height: 350px;
  }
  .contact-items {
    flex-direction: column;
    align-items: stretch;
  }

  .contact-i {
    justify-content: flex-start;
    padding: 15px 24px;
  }

  .contact-i svg {
    width: 36px;
    height: 36px;
  }
  .footer-menu {
    align-items: flex-start;
  }

  .gallery {
        grid-template-columns: repeat(2, 1fr);
        grid-template-rows: auto;
      }

      .big-left, .big-right {
        grid-column: 1 / -1;
        grid-row: auto;
        height: 250px;
      }

      .gallery img {
        height: 150px;
      }
  .footer-menu-container {
    flex-direction: column;
    align-items: flex-start;
    gap: 14px;
  }

  .bottom-logo {
    justify-content: flex-start;
  }
}


@media (max-width: 425px){
.about-images img{
    max-width: 270px;
  }
}

@media (max-width: 375px) {
  .burger{
    font-size: 18px;
  }
  .main-text h2{
    font-size: 20px;
  }
  .price-text{
font-size: 22px;
  }
.tarif-card_box {
  width: 270px;
}
.section-title{
  font-size: 25px;
}
}


    







.button-1{
  position: relative;
  display: inline-block;
  background: linear-gradient(to bottom, var(--bcg-2), rgb(71, 55, 49));
  color: var(--text-2);
  font-weight: 600;
  font-size: 18px;
  border: none;
  padding: 14px 24px;
  cursor: pointer;
  box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
  animation: button-shimmer 2s infinite;
  transition: all 0.3s ease-in-out;
}

.button-1:hover {
  background: linear-gradient(to bottom, var(--bcg-2), #25b2bf);
  animation: button-particles 1s ease-in-out infinite;
  transform: translateY(-2px);
}

.button-1:active {
  transform: scale(0.95);
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
}

@keyframes button-shimmer {
  0% {
    background-position: left top;
  }

  100% {
    background-position: right bottom;
  }
}

@keyframes button-particles {
  0% {
    background-position: left top;
  }

  100% {
    background-position: right bottom;
  }
}

.button-2 {
 appearance: button;
 background-color: var(--bcg-2);
 border: solid transparent;
 border-radius: 25px;
 border-width: 0 0 4px;
 box-sizing: border-box;
 color: var(--text-2);
 cursor: pointer;
 display: inline-block;
 font-size: 20px;
 font-weight: 600;
 letter-spacing: .8px;
 margin: 0;
 outline: none;
 overflow: visible;
 padding: 14px 24px;
 text-align: center;
 text-transform: uppercase;
 touch-action: manipulation;
 transform: translateZ(0);
 transition: filter .2s;
 user-select: none;
 -webkit-user-select: none;
 vertical-align: middle;
}

.button-2:after {
 background-clip: padding-box;
 background-color: #0aaebd;
 border: solid transparent;
 border-radius: 25px;
 border-width: 0 0 4px;
 bottom: -4px;
 content: "";
 left: 0;
 position: absolute;
 right: 0;
 top: 0;
 z-index: -1;
}

.button-2:main, .button-2:focus {
 user-select: auto;
}

.button-2:hover:not(:disabled) {
 filter: brightness(1.1);
}

.button-2:disabled {
 cursor: auto;
}

.button-2:active:after {
 border-width: 0 0 0px;
}

.button-2:active {
 padding-bottom: 14px;
}

.button-3 {
  padding: 14px;
  border: 1px solid var(--text-2);
  border-radius: 25px;
  transition: all 0.3s;
  cursor: pointer;
  background: var(--bcg-2);
  color: var(--text-2);
  font-size: 20px;
  font-weight: 600;
}

.button-3:hover {
  background: var(--lemon);
  color: white;
  font-size: 20px;
}

.button-4{
  width: fit-content;
  padding: 14px;
  font-size: 18px;
  border-radius: 25px;
  border: 2px solid var(--text-2);
  box-shadow: 0px 0px 20px -20px;
  cursor: pointer;
  background-color: var(--bcg-2);
  color: var(--text-2);
  transition: all 0.2s ease-in-out 0ms;
  user-select: none;
}

.button-4:hover {
  background-color: #F2F2F2;
  box-shadow: 0px 0px 20px -18px;
}

.button-4:active {
  transform: scale(0.95);
}

.button-5 {
  width: fit-content;
 background-color: var(--bcg-2);
 border: none;
 padding: 14px;
 font-size: 18px;
 border-radius: 25px;
 color: var(--text-2);
 box-shadow: 0 0.4rem #dfd9d9;
 cursor: pointer;
}

.button-5:active {
 color: white;
 box-shadow: 0 0.2rem #dfd9d9;
 transform: translateY(0.2rem);
}

.button-5:hover:not(:disabled) {
 background: #333c37;
 color: white;
 text-shadow: 0 0.1rem #bcb4b4;
}

.button-5:disabled {
 cursor: auto;
 color: #2b2521;
}




       
</style>



</head>
<body>

<header class="header-container stock__carouselno" id="heder">
  <div class="header-menu-box">
    <a href="./">
      <div class="top-header-title">
        <h3>Brewcentez</h3>
        <img src="icon.png" alt="Logo">
      </div>
    </a>

    <div class="burger" id="burger">Menu</div>
    <nav class="mobile-menu" id="mobileMenu">
      <div class="close" id="closeBtn">&times;</div>
      <ul>
        <li><a href="/">Home</a></li>
        <li><a href="./#aboutus">About us</a></li>
        <li><a href="./#worker">Our People</a></li>
        
        <li><a href="./#gallery">Gallery</a></li>
        
        <li><a href="./#contact">Contacts</a></li>
        
      </ul>
    </nav>
  </div>
  <section class="head-section wrap-padding">
    <div class="head-container wrap-margin">
      <div class="head-text-btn">
        <h2>Welcome to Brewcentez, your ultimate destination for premium coffee and tea experiences. We are dedicated to bringing you the finest blends, expert brewing techniques, and a cozy atmosphere where every cup is crafted with passion and precision. Discover the perfect sip that energizes your day and warms your spirit.</h2>
        
      </div>
    </div>
</section>
</header>




<style>
	* {
		padding: 0;
		margin: 0;
	}
	#mainWrapp-returnsqr--menu{
		margin: 0px;
		padding: 0px;
		font-family: 'Rokkitt', sans-serif;
		width: 100%;
		font-size: 17px;
		padding: 346px 0px;
	}
	.bodyClass1-returnsqr--menu{
		background: #fcfcfc;
		color: #000000;
	}
	.bodyClass2-returnsqr--menu{
		background: #9ddfd3;
		color: #fff;
	}
	.bodyClass3-returnsqr--menu{
		background: #fff;
		color: #111;
	}
	.wrapage-block-returnsqr--menu{
		background-size: 100%;
		width: 100%;
	}
	.box_main-returnsqr--menu{
		width: 100%;
		margin: 0 auto;
		text-align: center;
		display: flex;
		justify-content: center;
		align-self: center;
		align-items: center;
	}
	.box_main-returnsqr--menu h2{
		font-size: 24px;
		padding: 0px 0px 25px;
	}
	.box_main-returnsqr--menu p{
		font-weight: 500;
		font-size: 18px;
	}
	p{
		margin-bottom: 10px;
	}
	.mainBlock-returnsqr--menu{
		text-align: start;
	}
	.mainBlock-returnsqr--menu ul{
		text-align: start;
		padding: 20px;
		display: flex;
		flex-direction: column;
		gap: 15px;
	}
	.mainBlock-returnsqr--menu ul>li span{
		font-weight: bold;
	}
	.mainBlock-returnsqr--menu{
		max-width: 1019px;
		margin: 0 auto;
		padding: 40px;
		background: #7b7d008c;
		border-radius: 0px;
	}
	.mainBlock-returnsqr--menu .cBlock-returnsqr--menu{
		text-align: start;
	}

	.bodyClass3-returnsqr--menu .mainBlock-returnsqr--menu{
		background: none;
		border-top: 2px solid #9ddfd3;
		border-bottom: 2px solid #9ddfd3;
	}
	.bodyClass2-returnsqr--menu .mainBlock-returnsqr--menu{
		background: #290001;
		color: #fff !important;
		box-shadow: 0px 0px 0px #290001;
	}
	.bodyClass2-returnsqr--menu .mainBlock-returnsqr--menu p{
		color: #fff !important;
	}
	.bodyClass1-returnsqr--menu .mainBlock-returnsqr--menu{
		background: #ffffff;
		color: #000000;
		border-left: 4px solid #E79E4F;
	}
	.bodyClass1-returnsqr--menu .mainBlock-returnsqr--menu p{
		color: #000000 !important;
	}
	.order-returnsqr--menu{
		font-size: 18px !important;
	}

	  @media screen and (max-width: 639px) {
		  .box_main-returnsqr--menu p{
			padding: 0px 15px;
		  }
		  .box_main-returnsqr--menu h2{
			  padding: 0px 10px 15px;
		  }
		.mainBlock-returnsqr--menu{
			padding: 15px;
		}


	}
	@media screen and (max-width: 480px) {
		#mainWrapp-returnsqr--menu{
			height: 100%;
		}
	}
</style>
<div class="bodyClass1-returnsqr--menu" id="mainWrapp-returnsqr--menu">


	<div class="wrapage-block-returnsqr--menu">
		<div class="box_main-returnsqr--menu">
			<div class="mainBlock-returnsqr--menu">
				<p>Dear Valued Client,</p>
<p>Your confidence in our services is deeply valued. We've successfully received your inquiry and are currently addressing it with the utmost care.</p>
<p>Be assured that our expert team is now diligently working to fulfill your request. Striving for excellence in servicing your needs, our primary aim is to deliver outstanding quality and achieve your complete satisfaction.</p>
<p>Should you have any further questions or need additional support, please feel free to reach out via your preferred method of communication. We cherish each client and are always here to provide assistance.</p>
<p class="cBlock-returnsqr--menu">Warmest regards, The Team!</p>
			</div>
		</div>
	</div>


</div>



  <section class="footer-section">
      <div class="footer-container"> 

         <div class="footer-menu">
           <a href="./">
             <div class="bottom-logo">
               <img src="icon.png" alt="Logo">
               <p>Brewcentez</p>
             </div>
           </a>

          <nav class="footer-menu-container">
               <a href="./">Home</a>
               <a href="./#aboutus">About us</a>
               <a href="./#worker">Our People</a>
               
               
               <a href="./#gallery">Gallery</a>
               
               
               <a href="./#contact">Contacts</a>
               
               <a href="Privacy.html">Privacy policy</a>
               <a href="terms.html">Terms & Conditions</a>
               <a href="disclaimer.html">Disclaimer</a>
           </nav>
         </div>
         <p class="footer-copy">© 2026</p>
      </div>

  </section>
  
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      const burger = document.getElementById("burger");
      const mobileMenu = document.getElementById("mobileMenu");
      const closeBtn = document.getElementById("closeBtn");
  
      burger.addEventListener("click", function () {
        mobileMenu.classList.add("active");
      });
  
      closeBtn.addEventListener("click", function () {
        mobileMenu.classList.remove("active");
      });
    });
  </script>  
  
  
  


</body>
</html>
