<div class="row">
    <div class="col-xl-12 col-md-6" style="background-color: #00a2de;">
        <div class="directory-card">
            <div class="card-body text-center">
                <h5 class="mt-0 mb-1 text-white" style="font-size: 27px;font-weight: 600;">
                    Indian School Salalah
                </h5>

                <p class="mb-0 text-white">P.O. Box, 2305, Salalah - 211</p>
                <p class="mb-0 text-white">Sultanate Of Oman.</p>

                <p class="mb-0 text-white">
                    <b>Office:</b> +968 23235700 |
                    <b>Email:</b> contactus@indianschoolsalalah.com
                </p>

                <p class="mb-0 text-white">
                    For Registration Related Queries Please Contact<br/>
                    <strong class="text-white">Mr. Mohammad Javed – HoD, Computer Science</strong>
                    <strong class="text-white">00968-9730 3964</strong><br/>
                    <strong class="text-white">Mr. Anto Lalu – HoD, Commerce Department</strong>
                    <strong class="text-white">00968-9909 4780</strong>
                </p>

                <hr style="border: 1px solid #fff;" />

                <p class="mb-0 text-white">
                    Copyrights ©
                    <a href="#"><strong class="text-white">Indian School Salalah</strong></a>.
                    Sultanate of Oman All rights reserved.<br/>

                    <span class="font-size-12">Powered by: <u>Megastore</u></span><br />

                    <span class="visitor-counts">
                        <?php
                            \DB::table('visitor_counts')->update(['count' => DB::raw('count+1')]);
                            echo \DB::table('visitor_counts')->select('count')->first()->count;
                        ?>
                    </span>
                </p>
            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\alumni\resources\views/layouts/footer.blade.php ENDPATH**/ ?>