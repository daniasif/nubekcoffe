<section id="review" class="pub">
    <div class="wrap">
        <h2>What people say</h2>
        <div class="tog" id="rsrc" style="margin-top:16px">
            <button class="on" data-r="own">Nubek reviews</button>
            <button data-r="g">Google Maps</button>
        </div>
        <div id="ownbox">
            <div class="revs" id="revs"></div>
        </div>
        <div id="gbox" style="display:none">
            <p style="margin:18px 0 0"><b class="star" style="font-size:1.4rem" id="grat"></b> <span id="gcnt"></span> <small class="hint">(sample data until the Laravel API is connected)</small></p>
            <div class="revs" id="grevs"></div>
            <a class="btn alt" target="_blank" rel="noopener" href="https://search.google.com/local/writereview?placeid=GANTI_PLACE_ID">Write a review on Google Maps</a>
        </div>
        <form class="form" id="vform" style="max-width:560px;border-color:var(--ink)">
            <b>Write a review</b>
            <div class="row">
                <label>Favorite menu<select id="vitem"></select></label>
                <label>Stars
                    <select id="vstar">
                        <option>5</option>
                        <option>4</option>
                        <option>3</option>
                        <option>2</option>
                        <option>1</option>
                    </select>
                </label>
            </div>
            <label>Your story<textarea id="vtext" rows="3" required></textarea></label>
            <button class="btn" type="submit">Send review</button>
        </form>
    </div>
</section>
