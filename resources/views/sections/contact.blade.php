<section id="contact" class="section-pad">
    <div class="wrap grid lg:grid-cols-[.8fr_1.2fr] gap-10">
        <div>
            <h2 class="display mb-6 leading-[normal] text-ink font-heading font-semibold text-[1.5625rem]">Get in touch</h2>
            <address class="not-italic space-y-3">
                <p class="leading-[normal] text-ink font-normal text-[1.0625rem]">Aventra International Agency Ltd</p>
                <p class="leading-[normal] text-muted font-normal text-[1rem]">Ntinda, Kampala, Uganda</p>
                <a class="block underline leading-[normal] text-ink font-normal text-[1rem]" href="tel:+256786306670">Phone: +256 786 306 670</a>
                <a class="block underline leading-[normal] text-ink font-normal text-[1rem]" href="mailto:info@aventraug.com">Email: info@aventraug.com</a>
                <a class="block underline leading-[normal] text-ink font-normal text-[1rem]" href="https://www.aventraug.com" target="_blank" rel="noopener noreferrer">Website: www.aventraug.com</a>
            </address>
            <a class="btn mt-6 bg-teal leading-[normal] text-white font-normal text-[1rem]" href="https://wa.me/256786306670" target="_blank" rel="noopener noreferrer">Enquire on WhatsApp</a>
            <h3 class="mt-10 mb-3 leading-[normal] text-ink font-normal text-[1.1875rem]">Follow Aventra</h3>
            @include('partials.socials')
            <p class="body-copy mt-3 leading-[normal] text-muted font-normal text-[1rem]">Follow Aventra on Instagram, Facebook, TikTok, LinkedIn and X for updates.</p>
            <p id="social-status" role="status" aria-live="polite" class="mt-2"></p>
        </div>
        <div class="card p-6 md:p-9">
            <h3 class="display mb-6 leading-[normal] text-ink font-heading font-semibold text-[1.1875rem]">Send an enquiry</h3>
            <form id="contact-form" class="form-grid" novalidate="" method="post" action="{{ route('enquiries.store') }}">
                @csrf
                <div>
                    <label class="field-label leading-[normal] text-ink font-normal text-[1rem]" for="form-name">Full name</label>
                    <input id="form-name" name="full_name" autocomplete="name" class="field" required="">
                </div>
                <div>
                    <label class="field-label leading-[normal] text-ink font-normal text-[1rem]" for="form-phone">Phone number</label>
                    <input id="form-phone" name="phone" type="tel" autocomplete="tel" class="field">
                </div>
                <div>
                    <label class="field-label leading-[normal] text-ink font-normal text-[1rem]" for="form-email">Email address</label>
                    <input id="form-email" name="email" type="email" autocomplete="email" class="field">
                </div>
                <div>
                    <label class="field-label leading-[normal] text-ink font-normal text-[1rem]" for="form-interest">Programme or service of interest</label>
                    <select id="form-interest" name="programme_interest" class="field" required="">
                        <option value="">Select an interest</option>
                        <option>Study Abroad</option>
                        <option>China Scholarships</option>
                        <option>Agriculture Paid Internships</option>
                        <option>IELTS</option>
                        <option>International Career Opportunities</option>
                        <option>Hospitality &amp; Tourism</option>
                        <option>Healthcare &amp; Caregiving</option>
                        <option>Agriculture &amp; Farm Operations</option>
                        <option>Manufacturing &amp; Industrial Services</option>
                        <option>Food Production &amp; Processing</option>
                        <option>Skilled Trades &amp; Technical Services</option>
                        <option>Air Ticketing</option>
                        <option>Visa Application Assistance</option>
                        <option>Hotel Bookings &amp; Accommodation</option>
                        <option>Safaris &amp; Tour Packages</option>
                        <option>Travel Insurance</option>
                        <option>Other enquiry</option>
                    </select>
                </div>
                <div class="wide">
                    <label class="field-label leading-[normal] text-ink font-normal text-[1rem]" for="form-message">Message</label>
                    <textarea id="form-message" name="message" rows="5" class="field" required=""></textarea>
                </div>
                <div class="wide">
                    <button class="btn bg-teal leading-[normal] text-white font-normal text-[1rem]" type="submit">Send Enquiry</button>
                    <p class="body-copy mt-3 leading-[normal] text-muted font-normal text-[1rem]">Please include a phone number or email address so Aventra can reply. Do not send sensitive identity documents in this form.</p>
                    <p class="form-status mt-3 text-sm" role="status" aria-live="polite"></p>
                </div>
            </form>
        </div>
    </div>
</section>
