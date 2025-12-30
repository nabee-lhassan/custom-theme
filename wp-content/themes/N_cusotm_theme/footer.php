<footer class="site-footer">
    <div class="footer-columns">

<div class="footer-col">
</div>


<?php if (has_nav_menu('footer_menu_1')) : ?>
            <div class="footer-col">
                <?php wp_nav_menu(['theme_location' => 'footer_menu_1']); ?>
            </div>
        <?php endif; ?>

<?php if (has_nav_menu('footer_menu_2')) : ?>
    <?php wp_nav_menu(['theme_location' => 'footer_menu_2']); ?>
</div>
<?php endif; ?>

<div class="footer-col">
</div>

    </div>



<div>

  <p>© <?php echo date('Y'); ?> <?php bloginfo('name'); ?></p>

</div>
</footer>
<?php wp_footer(); ?>
</body>

</html>
