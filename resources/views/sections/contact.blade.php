<section id="contact" class="section-pad">
    <div class="wrap grid lg:grid-cols-[.85fr_1.15fr] gap-10 lg:gap-14 items-start">
        <div>
            <p class="eyebrow mb-3">Let’s plan your next step</p>
            <h1 class="display mb-4 text-ink font-heading font-semibold text-[2rem] md:text-[2.25rem]">Contact Us</h1>
            <p class="body-copy mb-7 max-w-md text-[1rem]">For a particular service, use its dedicated form. For a general question, contact our team here.</p>
            <address class="contact-details not-italic">
                <p>Aventra International Agency Ltd</p>
                <p>Ntinda, Kampala, Uganda</p>
                <a href="tel:+256786306670">Phone: +256 786 306 670</a>
                <a href="mailto:info@aventraug.com">Email: info@aventraug.com</a>
                <a href="https://www.aventraug.com" target="_blank" rel="noopener noreferrer">Website: www.aventraug.com</a>
            </address>
            <a class="btn mt-7 bg-teal leading-[normal] text-white font-normal text-[1rem]" href="https://wa.me/256786306670" target="_blank" rel="noopener noreferrer">Enquire on WhatsApp</a>
        </div>

        <div class="card p-6 md:p-9">
            <h3 class="display mb-2 text-ink font-heading font-semibold text-[1.25rem]">Send a general message</h3>
            <p class="body-copy mb-6 text-[0.95rem]">Required fields are marked *. Please do not include passport numbers, payment details or medical information.</p>
            {{-- Posts to EnquiryController as a general enquiry; links from "Enquire about…" buttons pass ?interest= to label the message --}}
            <form id="contact-form" class="enquiry-form form-grid" novalidate method="post" action="{{ route('enquiries.store') }}">
                @csrf
                <input type="hidden" name="form_type" value="general">
                <input type="hidden" name="programme_interest" value="{{ request('interest', 'General message') }}">
                <div>
                    <label class="field-label" for="contact-name">Full name *</label>
                    <input id="contact-name" name="full_name" autocomplete="name" class="field" required>
                </div>
                <div>
                    <label class="field-label" for="contact-phone">Phone number *</label>
                    <input id="contact-phone" name="phone" type="tel" autocomplete="tel" class="field" required>
                </div>
                <div class="wide">
                    <label class="field-label" for="contact-email">Email address *</label>
                    <input id="contact-email" name="email" type="email" autocomplete="email" class="field" required>
                </div>
                <div class="wide">
                    <label class="field-label" for="contact-message">Your message *</label>
                    <textarea id="contact-message" name="message" rows="5" class="field" required></textarea>
                </div>
                <div class="wide">
                    <button class="btn bg-teal leading-[normal] text-white font-normal text-[1rem]" type="submit">Send message</button>
                    <p class="form-status mt-3 text-sm" role="status" aria-live="polite"></p>
                </div>
            </form>
        </div>
    </div>
</section>
