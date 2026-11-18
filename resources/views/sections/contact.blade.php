{{-- Contact: bright photo under a white wash; details on the left, the form card on the right --}}
<section id="contact" class="contact-hero section-pad">
    <img class="contact-hero-img" loading="eager" alt="" src="{{ asset('images/contact-bg.jpg') }}">
    <div class="wrap contact-hero-inner grid lg:grid-cols-[.85fr_1.15fr] gap-10 lg:gap-14 items-start">
        <div class="lg:pt-6">
            <p class="eyebrow mb-3">Let’s plan your next step</p>
            <h1 class="display mb-4 text-ink font-heading font-semibold text-[2rem] md:text-[2.5rem]">Contact Us</h1>
            <p class="mb-8 max-w-md leading-[1.65] text-muted text-[1.0625rem]">For a particular service, use its dedicated form. For a general question, contact our team here.</p>
            <address class="contact-details not-italic">
                <p class="contact-row">
                    <span class="contact-icon"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg></span>
                    <span><strong>Aventra International Agency Ltd</strong><br>Amponye Complex, Ntinda<br>First Floor, Room 228<br>Kampala, Uganda</span>
                </p>
                <a class="contact-row" href="tel:+256786306670">
                    <span class="contact-icon"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg></span>
                    <span><small>Call us</small>+256 786 306 670</span>
                </a>
                <a class="contact-row" href="mailto:info@aventraug.com">
                    <span class="contact-icon"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg></span>
                    <span><small>Email us</small>info@aventraug.com</span>
                </a>
                <a class="contact-row" href="https://www.aventraug.com" target="_blank" rel="noopener noreferrer">
                    <span class="contact-icon"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg></span>
                    <span><small>Website</small>www.aventraug.com</span>
                </a>
            </address>
            <a class="btn mt-8 bg-teal hover:bg-[#127a82] leading-[normal] text-white font-bold text-[1rem]" href="https://wa.me/256786306670" target="_blank" rel="noopener noreferrer">Enquire on WhatsApp</a>
        </div>

        <div class="card contact-form-card p-6 md:p-9">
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
