<!-- BEGIN VENDOR JS-->
<script src="{{url('template/body/js/vendors.min.js')}}"></script>
<!-- BEGIN VENDOR JS-->
<!-- BEGIN PAGE VENDOR JS-->
<!-- END PAGE VENDOR JS-->
<!-- BEGIN THEME  JS-->
<script src="{{url('template/body/js/plugins.js')}}"></script>
<script src="{{url('template/body/js/search.js')}}"></script>
<!-- END THEME  JS-->
<!-- BEGIN PAGE LEVEL JS-->
<!-- END PAGE LEVEL JS-->

{{-- import firebase --}}
<script type="module">
    // Import the functions you need from the SDKs you need
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.8.1/firebase-app.js";
    // TODO: Add SDKs for Firebase products that you want to use
    // https://firebase.google.com/docs/web/setup#available-libraries

    // Your web app's Firebase configuration
    const firebaseConfig = {
        apiKey: "AIzaSyBTgojgLHvDe0or1Ow_VhyjVbUfvLbIAZc",
        authDomain: "chat-mini-zone-404910.firebaseapp.com",
        projectId: "chat-mini-zone-404910",
        storageBucket: "chat-mini-zone-404910.appspot.com",
        messagingSenderId: "867335328199",
        appId: "1:867335328199:web:80fa5d85e891c9a3c849e2"
    };

    // Initialize Firebase
    const app = initializeApp(firebaseConfig);

</script>
<script>

    const messaging = firebase.me
</script>
