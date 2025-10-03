<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    .row {
        margin: 0;
    }

    .main {
        background: #fff;

    }

    body {
        font-style: normal;
        line-height: normal;
        font-family: "Schibsted Grotesk", sans-serif;
        font-optical-sizing: auto;
    }

    .text-whites {
        color: #fff;
    }

    .read-more-btn {
        background: linear-gradient(#555, #333);
        border: 1px solid #222;
        border-radius: 4px;
        color: #fff;
        padding: 11px 20px;
        font-size: 14px;
        font-weight: bold;
        cursor: pointer;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.2),
            0 1px 2px rgba(0, 0, 0, 0.5);
        transition: background 0.3s ease;
        text-decoration: none;
    }

    .read-more-btn:hover {
        background: linear-gradient(#666, #444);
    }

    /* FIRST SECTION */
    .carousel-container {
        
        justify-content: center;
        display: flex;
        position: relative;
        width: 100%;
        height: auto;
      padding-top:10px;
      /* background-color: red; */
            padding-bottom:100px;
        /* max-width: 900px; */
        overflow: hidden;
    }

    .carousel-track {
        display: flex;
        width: 100%;
        transition: transform 0.6s ease;
    }

    .carousel-item {
        width: 33.4%;
        /* min-width: 200px; */
        height: auto;
        margin: 0px !important;
        border-radius: 12px;
        flex-shrink: 0;
        transition: transform 0.4s, opacity 0.4s;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 2rem;
        color: #fff;
        opacity: 0.4;
        transform: scale(0.9);
        transition: 0.7s;
    }

       
    .card-title{
        color: #000;
    }
    .text-primary{
        color: #000 !important;
    }
    .text-blue{
        color:#1368a6;
    }

    /* .carousel-item {
        transform: scale(0.9);
        opacity: 0.6;
    } */

    .carousel-item.active {
        transform: scale(1);
        opacity: 1;
        /* box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        z-index: 2; */
    }

    .carousel-btn {

        transform: translateY(-50%);
        border:  2px solid #e7aa2d !important;
        background: #FFF;
        border: none;
        padding: 12px;
        border-radius: 50%;
        cursor: pointer;
        font-size: 18px;
        color: #333;
        font-size:30px;
        height: 70px;
        width:70px;
    }

    .btn-next-prev-wrap {
        background-color: red;
        height: 0px;
        width: 100%;
        display: flex;
        justify-content: space-around;
        position: absolute;
    }
    .card-article{
    
        /* padding:40px; */
      
    }
    .line{
        margin-top: 30px;
            border-bottom: solid 1px gray;
            width: 100%;
    }
    /* .carousel-btn.prev { left: -50px; }
  .carousel-btn.next { right: -50px; } */
</style>