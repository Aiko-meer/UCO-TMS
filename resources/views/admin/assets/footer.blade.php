 
        <!-- jQuery -->
        <script src="{{ asset('assets/vendor/jquery.min.js') }}"></script>

        <!-- Bootstrap -->
        <script src="{{ asset('assets/vendor/popper.min.js') }}"></script>
        <script src="{{ asset('assets/vendor/bootstrap.min.js') }}"></script>
        

        <!-- Perfect Scrollbar -->
        <script src="{{ asset('assets/vendor/perfect-scrollbar.min.js') }}"></script>

        <!-- DOM Factory -->
        <script src="{{ asset('assets/vendor/dom-factory.js') }}"></script>

        <!-- MDK -->
        <script src="{{ asset('assets/vendor/material-design-kit.js') }}"></script>

        <!-- App JS -->
        <script src="{{ asset('assets/js/app.js') }}"></script>

        <!-- Highlight.js -->
        <script src="{{ asset('assets/js/hljs.js') }}"></script>

        <!-- Global Settings -->
        <script src="{{ asset('assets/js/settings.js') }}"></script>

        <!-- Chart.js -->
        <script src="{{ asset('assets/vendor/Chart.min.js') }}"></script>
        <script src="{{ asset('assets/js/chartjs.js') }}"></script>

         <!-- Tables -->

           <!-- Vendor JS -->
        <script src="{{asset('assets/vendor/jquery.nestable.js')}}"></script>
        <!-- Initialize -->
        <script src="{{asset('assets/js/nestable.js')}}"></script>
          <!-- List.js -->
        <script src="{{ asset('assets/vendor/list.min.js') }}"></script>
        <script src="{{ asset('assets/js/list.js') }}"></script>

        <!-- Action-column menus (keeps dropdowns visible inside scrollable tables) -->
        <script src="{{ asset('assets/js/action-menu.js') }}"></script>

        <!-- Table pagination (10 rows per page) -->
        <script src="{{ asset('assets/js/table-pagination.js') }}"></script>

        <!-- Status filter under the search box (needs the pagination script above) -->
        <script src="{{ asset('assets/js/request-filters.js') }}"></script>

      

         <!-- Flatpickr -->
        <script src="{{ asset('assets/vendor/flatpickr/flatpickr.min.js')}}"></script>
        <script src="{{asset('assets/js/flatpickr.js')}}"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

 <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js"></script>
<script type="text/javascript">
   (function(){
      emailjs.init({
         publicKey: "JWzspsPmKdKgYFuWG", 
      });
   })();
</script>

{{-- Opens the request detail modal when a notification deep-links here (?open=...) --}}
@include('admin.assets.deeplink')
