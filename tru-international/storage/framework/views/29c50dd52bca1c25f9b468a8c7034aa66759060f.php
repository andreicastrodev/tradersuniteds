<style>
    .Be_a_TRU {
        width:100%;
        padding:12px 4px;
        cursor:pointer;
        font-size:17px;
        font-weight: 600;
        color: #fff;
        border: none;
        border-radius: 64px;
        background: linear-gradient(90deg, #FFC400 -1.92%, #F17727 63.45%);
        background-size: 200%;
        background-position: 0%;
        box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.25), inset 0px -1px 0px rgba(255, 255, 255, 0.2);
        transition: all 0.7s ease-in-out;
        cursor: pointer;
    }
    .Be_a_TRU:hover {
        background-position: 100%;
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.25), inset 0px -2px 0px rgba(255, 255, 255, 0.2);
    }
    .Be_a_TRU:focus {
        background-position: 100%;
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.25), inset 0px -2px 0px rgba(255, 255, 255, 0.2);
    }
    .Be_a_TRU:active {
        background-size: 100%;
        box-shadow: 0px 1px 3px rgba(0, 0, 0, 0.25), inset 0px -1px 0px rgba(255, 255, 255, 0.2);
    }
    .btn-conteiner {
        display: flex;
        --color-text: #ffffff;
        --color-background: #FFC400;
        --color-outline: #ff145b80;
        --color-shadow: #00000080;
    }
    .btn-content {
        display: flex;
        align-items: center;
        padding: 13px 30px;
        text-decoration: none;
        font-weight: 700;
        font-size: 12px;
        color: #fff !important;
        background: linear-gradient(90deg, #FFC400 -1.92%, #F17727 63.45%);
        transition: 1s;
        border-radius: 100px;
        box-shadow: 0 0 0.2em 0 #FFC400;
    }
    .btn-title {
        margin: auto;
    }
    .btn-content:hover, .btn-content:focus {
        transition: 0.5s;
        -webkit-animation: btn-content 1s;
        animation: btn-content 1s;
        outline: 0.1em solid transparent;
        outline-offset: 0.2em;
        box-shadow: 0 0 0.4em 0 #FFC400;
    }
    .btn-content .icon-arrow {
        transition: 0.5s;
        margin-right: 0px;
        transform: scale(0.6);
    }
    .btn-content:hover .icon-arrow {
        transition: 0.5s;
        margin-right: 25px;
    }
    .icon-arrow {
        width: 20px;
        margin-left: 15px;
        position: relative;
        top: 6%;
    }
    #arrow-icon-one {
        transition: 0.4s;
        transform: translateX(-60%);
    }
    #arrow-icon-two {
        transition: 0.5s;
        transform: translateX(-30%);
    }
    .btn-content:hover #arrow-icon-three {
        animation: color_anim 1s infinite 0.2s;
    }
    .btn-content:hover #arrow-icon-one {
        transform: translateX(0%);
        animation: color_anim 1s infinite 0.6s;
    }
    .btn-content:hover #arrow-icon-two {
        transform: translateX(0%);
        animation: color_anim 1s infinite 0.4s;
    }
    @keyframes  color_anim {
        0% {
            fill: white;
        }
        50% {
            fill: #FFC400;
        }
        100% {
            fill: white;
        }
    }
    @-webkit-keyframes btn-content {
        0% {
            outline: 0.2em solid #FFC400;
            outline-offset: 0;
        }
    }
    @keyframes  btn-content {
        0% {
            outline: 0.2em solid #FFC400;
            outline-offset: 0;
        }
    }
    .eigth-section-btn {
        padding: 13px 30px;
        width: 207px;
        cursor: pointer;
        color: #fff !important;
        font-size: 17px;
        font-weight: 600;
        border-radius: 64px;
        transform: translate(-50%, -50%);
        top: 50%;
        left: 50%;
        border: none;
        position: absolute;
        background: linear-gradient(90deg, #FFC400 -1.92%, #F17727 63.45%);
        transition: 0.1s;
        text-decoration: none;
        z-index: 2;
        display: none;
    }
    .eigth-section-btn::after {
        content: '';
        width: 100%;
        height: 100%;
        background-image: linear-gradient(90deg, #FFC400 -1.92%, #F17727 200.17%);
        filter: blur(15px);
        z-index: -1;
        position: absolute;
        left: 0;
        top: 0;
    }
    .eigth-section-btn:active {
        background: linear-gradient(90deg, #FFC400 -1.92%, #F17727 200.17%);
        transition: 0.5s;
    }
    @media (max-width: 767px) {
        .eigth-section-fourth-content-button {
            display: none;
        }
        .eigth-section-btn {
            display: block;
        }
    }
</style><?php /**PATH C:\Users\Support Manager\Desktop\tru-international\james - TRU\tru-international\Website - Test\TRU Main Website\tru-international\resources\views/pages/components/pages/button_css.blade.php ENDPATH**/ ?>