<!-- Footer Start -->
        <footer class="footer mt-auto py-3 bg-white text-center border-top">
            <style>
                .ds-corp-footer {
                    display: inline-flex;
                    flex-wrap: wrap;
                    align-items: center;
                    justify-content: center;
                    gap: 6px;
                    font-size: 13px;
                    color: #64748b;
                }
                .ds-corp-brand {
                    position: relative;
                    display: inline-flex;
                    align-items: center;
                    vertical-align: middle;
                    gap: 6px;
                    font-weight: 600;
                    color: #2563eb;
                    letter-spacing: 0.2px;
                    text-decoration: none;
                    cursor: pointer;
                    padding-bottom: 1px;
                }
                .ds-corp-logo {
                    height: 20px;
                    width: auto;
                    display: inline-block;
                    vertical-align: middle;
                    transition: transform 0.25s ease;
                }
                .ds-corp-brand:hover .ds-corp-logo {
                    transform: scale(1.1);
                }
                .ds-corp-brand::after {
                    content: "";
                    position: absolute;
                    left: 0;
                    bottom: 0;
                    width: 100%;
                    height: 1.5px;
                    background-color: #2563eb;
                    transform: scaleX(0);
                    transform-origin: left center;
                    transition: transform 0.25s ease;
                }
                .ds-corp-brand:hover::after {
                    transform: scaleX(1);
                }
            </style>
            <div class="container">
                <div class="ds-corp-footer">
                    <span>Copyright &copy; <span id="year"><?php echo date('Y'); ?></span></span>
                    <span class="text-muted mx-1">|</span>
                    <span>Designed by</span>
                    <a href="https://www.drishyasolutions.com/" target="_blank" rel="noopener noreferrer" class="ds-corp-brand"><img src="<?php echo base_url().'assets/images/brand-logos/profile.png'?>" alt="Drishya Solutions" class="ds-corp-logo"><span>Drishya Solutions</span></a>
                    <span class="text-muted mx-1">&bull;</span>
                    <span>All rights reserved.</span>
                </div>
            </div>
        </footer>
        <!-- Footer End -->

    </div>

     <script src="https://code.jquery.com/jquery-3.6.1.min.js" integrity="sha256-o88AwQnZB+VDvE9tvIXrMQaPlFFSUTR+nldQm1LuPXQ=" crossorigin="anonymous"></script>
     
    <!-- Scroll To Top -->
    <div class="scrollToTop">
        <span class="arrow"><i class="las la-angle-double-up"></i></span>
    </div>
    <div id="responsive-overlay"></div>
    <!-- Scroll To Top -->

    <!-- Popper JS -->
    <script src="<?php echo base_url().'assets/libs/@popperjs/core/umd/popper.min.js'?>"></script>

    <!-- Bootstrap JS -->
    <script src="<?php echo base_url().'assets/libs/bootstrap/js/bootstrap.bundle.min.js'?>"></script>

    <!-- Defaultmenu JS -->
    <script src="<?php echo base_url().'assets/js/defaultmenu.min.js'?>"></script>

    <!-- Node Waves JS-->
    <script src="<?php echo base_url().'assets/libs/node-waves/waves.min.js'?>"></script>

    <!-- Sticky JS -->
    <script src="<?php echo base_url().'assets/js/sticky.js'?>"></script>

    <!-- Simplebar JS -->
    <script src="<?php echo base_url().'assets/libs/simplebar/simplebar.min.js'?>"></script>
    <script src="<?php echo base_url().'assets/js/simplebar.js'?>"></script>

    <!-- Color Picker JS -->
    <script src="<?php echo base_url().'assets/libs/@simonwep/pickr/pickr.es5.min.js'?>"></script>

    
    <!-- Apex Charts JS -->
    <script src="<?php echo base_url().'assets/libs/apexcharts/apexcharts.min.js'?>"></script>
    
    

    <!-- Chartjs Chart JS -->
    <script src="<?php echo base_url().'assets/js/index.js'?>"></script>
    
    
    <!-- Custom-Switcher JS -->
    <script src="<?php echo base_url().'assets/js/custom-switcher.min.js'?>"></script>
    <!-- Custom JS -->
    <script src="<?php echo base_url().'assets/js/custom.js'?>"></script>


    <!-- Datatables Cdn -->
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.6/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

    <!-- Internal Datatables JS -->
    <script src="<?php echo base_url().'assets/js/datatables.js'?>"></script>
     
    <!-- App js -->
    <script src="<?php echo base_url().'/'?>assets/js/app.js"></script>
    <script src="<?php echo base_url().'/'?>assets/js/guest/guestproject.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/js-sha1/0.6.0/sha1.min.js"></script>
    <script src="<?php echo base_url().'/'?>assets/js/common.js"></script>
    <script type="text/javascript">
        base_url = '<?php echo base_url();?>';
    </script>


    <!-- Select2 Cdn -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <!-- Internal Select-2.js -->
    <script src="<?php echo base_url().'assets/js/select2.js'?>"></script>

    <!-- Visiting Card Scanner (jQuery) -->
    <script src="<?php echo base_url().'assets/js/card-scanner.js?v=22'?>"></script>
    <script src="<?php echo base_url().'assets/js/qrcode.min.js'?>"></script>
    <script src="<?php echo base_url().'assets/js/crm-enhancements.js?v=2'?>"></script>

</body>

</html>