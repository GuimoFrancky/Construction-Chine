<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>

<body>

<style type="text/css">
    
.main-product{
  height: 420px;
  margin-bottom: 130px;
  position: relative;
  width: 100%;
  display: grid;
  place-items: center;
  overflow: hidden;
}
.slide-track{
  display: flex;
  width: calc(250px*18);
  animation: scroll 40s linear infinite;
}
.slide-track:hover{
  animation-play-state: paused;
}
@keyframes scroll{
  0%{
    transform: translateX(0);
  }
  100%{
    transform: translateX(calc(-250px * 9));
  }
}

.move{
  height: 200px;
  width: 250px;
  display: flex;
  align-items: center;
  padding: 15px;
  perspective: 100px;

}
 img{
  width: 100%;
/*  height: 250px;*/
  transition: transform 1%;
}

.move img:hover{
  transform: translateZ(20px);
}

.main-product::before,
.main-product::after{
    background: linear-gradient(to right, rgba(255,255,255,1) 0%, rgba(255,255,255,9) 100%);
    contain: "";
    height: 100%;
    position: absolute;
    width: 15%;
    z-index: 2;
}
.main-product::before{
    left: 0;
    top: 0;
}

.main-product::after{
    right: 0;
    top: 0;
    transform: rotate(100deg);
}
</style>

<div class="main-product">
       <div class="slide-track">
           <div class="move">
               <img src="/assets/images/banner.jpg">
           </div>
           <div class="move">
               <img src="/assets/images/img (2).jpg">
           </div>
           <div class="move">
               <img src="/assets/images/de.jpg">
           </div>
           <div class="move">
               <img src="/assets/images/img (8).jpg">
           </div>
           <div class="move">
               <img src="/assets/images/img (11).jpg">
           </div>
           <div class="move">
               <img src="/assets/images/img (22).jpg">
           </div>
           <div class="move">
               <img src="/assets/images/img (24).jpg">
           </div>
           <div class="move">
               <img src="/assets/images/img (25).jpg">
           </div>
           <div class="move">
               <img src="/assets/images/img (26).jpg">
           </div>

           <!-- 9 image to move -->
           <div class="move">
               <img src="/assets/images/img (17).jpg">
           </div>
           <div class="move">
               <img src="/assets/images/img (18).jpg">
           </div>
           <div class="move">
               <img src="/assets/images/img (20).jpg">
           </div>
           <div class="move">
               <img src="/assets/images/img (21).jpg">
           </div>
           <div class="move">
               <img src="/assets/images/img (22).jpg">
           </div>
           <div class="move">
               <img src="/assets/images/img2.jpg">
           </div>
           <div class="move">
               <img src="/assets/images/img3.jpg">
           </div>
           <div class="move">
               <img src="/assets/images/img6.jpg">
           </div>
            <div class="move">
               <img src="/assets/images/img9.jpg">
           </div>

       </div>
   </div>

</body>
</html>