<?php if($_SESSION['login']) { ?>
        </main>
        
        <section class="footer-section" style="border-top: 1px solid rgba(255,255,255,0.05); background: transparent; padding: 20px;">
            <div class="row">
                <div class="col-md-12">
                    &copy; <?php echo date('Y');?> <strong>Modern LMS</strong> | Designed with a premium look.
                </div>
            </div>
        </section>

    </div>
    <!-- END MAIN RIGHT CONTENT WRAPPER -->
</div>
<!-- END APP CONTAINER -->
<?php } else { ?>
<!-- GUEST FOOTER -->
<section class="footer-section">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                &copy; <?php echo date('Y');?> <strong>Modern LMS</strong> | Designed with a premium look for a seamless library experience.
            </div>
        </div>
    </div>
</section>
<?php } ?>