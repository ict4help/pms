<link rel="shortcut icon" href="favicon.ico" type="image/x-icon">

<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous"> -->

<!-- Use version 5.2 because with v5.3 the table header row doesn't get (text-bg-secondary) -->
<link rel="stylesheet" href="{{ url('public/quickadmin/bootstrap-5.2.3-dist/css') }}/bootstrap.min.css"/>
<!-- https://icons.getbootstrap.com/ -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"/>

<link rel="stylesheet" href="{{ url('public/quickadmin/css') }}/bootstrap-datepicker-1.8.0.css"/>
<link rel="stylesheet" href="{{ url('public/quickadmin/fullcalendar') }}/fullcalendar.css"/>

<link rel="stylesheet" href="{{ url('public/quickadmin/css/reports') }}/2.9.2-semantic.min.css"/>
<link rel="stylesheet" href="{{ url('public/quickadmin/css/reports') }}/2.0.8-css-dataTables.semanticui.css"/>
<link rel="stylesheet" href="{{ url('public/quickadmin/css/reports') }}/3.0.2-css-buttons.semanticui.css"/>

<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.2/css/responsive.bootstrap5.css"/>

<style type="text/css">

/* Collapsed sidebar */
/* Default sidebar styling */
#sidebar-nav {
    width: 240px;
    transition: width 0.5s cubic-bezier(0.25, 1, 0.5, 1), opacity 0.3s ease-in-out;
    opacity: 1;
    overflow: hidden;
}

/* Full width for larger screens */
@media (min-width: 768px) {
    #sidebar-nav {
        width: 240px; /* Wide sidebar */
        /*display: block !important;*/ /* Always visible */
        opacity: 1;
    }

    #sidebar-nav.collapse:not(.show) {
        width: 240px; /* Prevent hiding on large screens */
        overflow: visible;
        opacity: 1;
    }
}

/* change transition animation to width when entire sidebar is toggled */
/*#sidebar-nav.collapse {
    -webkit-transition-timing-function: ease;
    -o-transition-timing-function: ease;
    transition-timing-function: ease;
    -webkit-transition-duration: .2s;
    -o-transition-duration: .2s;
    transition-duration: .2s;
}*/

/*#sidebar-nav.collapsing {
    opacity: 0.8;
    width: 0;
    -webkit-transition-timing-function: ease-in;
    -o-transition-timing-function: ease-in;
    transition-timing-function: ease-in;
    -webkit-transition-property: width;
    -o-transition-property: width;
    transition-property: width;
}*/

#content {
    width: 100vh;
    /*height: 100vh;*/
    position: relative;
    /*overflow-x: hidden;*/
}

</style>

<style>
    app_name_text {
      color: black;
      text-shadow: 1px 1px 1px #ffffff;
      font-family: "Monotype Corsiva";
      font-size: 1.5em; /* 40px/16=2.5em */
    }

    shadow_text {
      color: white;
      text-shadow: 1px 1px 2px #000000;
      font-family: "Monotype Corsiva";
      font-size: 1.5em; /* 40px/16=2.5em */
    }

    menu_text {
      color: #83898f;
      /*text-shadow: 1px 1px 2px #000000;*/
      font-family: "Calibri";
      font-size: 1.3em; /* 40px/16=2.5em */
      font-weight: bold;
    }

    menu_text:hover {
      /*color: darkgray;*/
      /*background-color: grey;
      font-size: 18px;*/
    }

    submenu_text {
      color: darkgray;
      /*text-shadow: 1px 1px 2px #000000;*/
      font-family: "Calibri";
      font-size: 1.2em; /* 40px/16=2.5em */
    }

    submenu_text:hover {
      color: black;
      /*background-color: yellow;
      font-size: 18px;*/
    }

    admin_menu_text {
      color: black;
      /*text-shadow: 1px 1px 2px #000000;*/
      font-family: "Calibri";
      font-size: 1.3em; /* 40px/16=2.5em */
    }

    a, u {
      text-decoration: none;
      color: #a8a7a7;
    } /*Remove the underline for anchors-links*/

    a:hover {
      color: grey;
      /*font-size: 18px;*/
    }

    p.small {
      line-height: 1.7px;
    }

    .border-left-primary {
        border-left: .35rem solid #4e73df !important;
    }

    /*On small screen phone we need to put the buttons on new row - on EmailLog page*/
    .responsive-container {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
        justify-content: center; /* Center items horizontally */
        row-gap: 1rem; /* increase vertical gap between rows (like 2 <br>) */
      }

</style>

<!-- Moving bar -->
<style>
    /* Container for the moving bar */
    .bar-container {
        width: 100%;
        height: 5px;
        background-color: #f8f9fa;
        position: relative;
        overflow: hidden;
    }

    /* Moving bar styling */
    .moving-bar {
        width: 20%;
        height: 100%;
        background-color: #3498db;
        position: absolute;
        animation: moveBar 4s ease-in-out infinite alternate;
    }

    /* Keyframes to move the bar left-to-right and back */
    @keyframes moveBar {
        0% {
            left: 0;
        }
        100% {
            left: 80%;
        }
    }
</style>