</main><footer class="site-footer"><div class="container footer-grid">
<div><a class="brand footer-brand" href="<?=url('index.php')?>"><span class="brand-mark">L</span><span>LAELO <b>DESIGNS</b><small>CREATIVE STUDIO</small></span></a><p>Thoughtful visuals. Bold ideas. Designs that make your brand stand out.</p></div>
<div><h4>Explore</h4><a href="<?=url('portfolio.php')?>">Portfolio</a><a href="<?=url('blog.php')?>">Blog & insights</a><a href="<?=url('contact.php')?>">Contact</a></div>
<div><h4>Get in touch</h4><p><?=e(setting('contact_email','hello@laelodesigns.com'))?></p><a href="https://wa.me/<?=e(preg_replace('/\D/','',setting('whatsapp',WHATSAPP_NUMBER)))?>" target="_blank" rel="noopener">WhatsApp</a></div>
</div><div class="container copyright">© <?=date('Y')?> LAELO DESIGNS. All rights reserved.</div></footer>
<script src="<?=url('assets/js/main.js')?>"></script></body></html>
