<?php
/**
 * Valhalla Security Labs - Dynamic Footer
 * Scripts, System Status, and Viking Branding
 */
?>

<footer class="bg-black text-secondary py-5 border-top border-danger mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h4 class="viking-font text-white mb-3">Valhalla Security Labs</h4>
                <p class="hacker-font small">
                    <span class="text-danger">//</span> PHD-LED OFFENSIVE RESEARCH<br>
                    <span class="text-danger">//</span> BOUNTY OPERATIONS: ACTIVE<br>
                    <span class="text-danger">//</span> UBUNTU 25 HARDENED ENV
                </p>
                <div class="social-icons mt-3">
                    <a href="https://github.com/Vargr-VSL" class="text-secondary me-3"><i class="fa-brands fa-github fa-lg"></i></a>
                    <a href="#" class="text-secondary me-3"><i class="fa-brands fa-hacker-news fa-lg"></i></a>
                    <a href="#" class="text-secondary"><i class="fa-solid fa-shield-halved fa-lg"></i></a>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <h5 class="text-white">OPERATIONS</h5>
                <ul class="list-unstyled small">
                    <li><a href="targets.php" class="text-secondary text-decoration-none hover-red">> Target Recon</a></li>
                    <li><a href="exploits.php" class="text-secondary text-decoration-none hover-red">> Exploit DB</a></li>
                    <li><a href="disclosures.php" class="text-secondary text-decoration-none hover-red">> Disclosures</a></li>
                </ul>
            </div>

            <div class="col-md-4 mb-4">
                <h5 class="text-white">SYSTEM STATUS</h5>
                <div class="p-2 border border-secondary rounded bg-dark">
                    <code class="small d-block text-success">
                        STATUS: ONLINE<br>
                        ENCRYPTION: ED25519_HARDENED<br>
                        OPERATOR: VARGR
                    </code>
                </div>
            </div>
        </div>

        <hr class="border-secondary">
        
        <div class="d-flex justify-content-between align-items-center small">
            <p class="m-0">&copy; <?php echo date("Y"); ?> Valhalla Security Labs. All Rights Reserved.</p>
            <p class="m-0 hacker-font text-danger">SKÖL!</p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script src="valhalla-core.js"></script>

<script>
    console.log("Valhalla Security Labs: Shield Wall Active.");
</script>

</body>
</html>