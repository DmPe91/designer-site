<section class="contact-form-section">
    <div class="container">
        <div class="contact-form-section__wrapper">
            
            <!-- Левая часть: текст и контакты -->
            <div class="contact-form-section__info">
                <h2 class="contact-form-section__title h2">
                    Есть проект? Давайте обсудим!
                </h2>
                <p class="contact-form-section__desc text-base">
                    Расскажите о вашей задаче, и я свяжусь с вами в течение часа 
                    с предварительной оценкой и планом работы.
                </p>
                
                <div class="contact-form-section__contacts">
                    <div class="contact-item">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                        </svg>
                        <a href="tel:+79001234567">+7 (900) 123-45-67</a>
                    </div>
                    
                    <div class="contact-item">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <polyline points="22,6 12,13 2,6"/>
                        </svg>
                        <a href="mailto:hello@example.com">hello@example.com</a>
                    </div>
                    
                    <div class="contact-item">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
                        </svg>
                        <a href="https://t.me/username" target="_blank">@username в Telegram</a>
                    </div>
                </div>
            </div>
            
            <!-- Правая часть: форма -->
            <form id="contactForm" class="contact-form js-ajax-form" action="#" novalidate>
                <div class="contact-form__row">
                    <div class="form-group">
                        <input type="text" name="name" placeholder="Ваше имя *" required>
                        <span class="form-error"></span>
                    </div>
                    <div class="form-group">
                        <input type="text" name="contact" placeholder="Telegram или телефон *" required>
                        <span class="form-error"></span>
                    </div>
                </div>

                <input type="hidden" name="action" value="submit_contact_form">
                
                <div class="form-group">
                    <select name="service" required>
                        <option value="" disabled selected>Выберите услугу</option>
                        <option value="Дизайн карточки">Дизайн карточки товара</option>
                        <option value="Инфографика">Инфографика для маркетплейсов</option>
                        <option value="Rich-контент">Rich-контент для Wildberries</option>
                        <option value="Макет сайта">Макет сайта</option>
                        <option value="Логотип">Логотип</option>
                        <option value="Другое">Другое</option>
                    </select>
                    <span class="form-error"></span>
                </div>
                
                <div class="form-group">
                    <textarea name="message" placeholder="Расскажите о проекте: что нужно сделать, сроки, бюджет" rows="5" required></textarea>
                    <span class="form-error"></span>
                </div>
                
               <!-- Чекбокс согласия -->
                <div class="form-group form-group--checkbox">
                    <label class="checkbox-label">
                        <input type="checkbox" name="agreement" required>
                        <span class="checkbox-text">
                            Я согласен(а) на 
                            <a href="/privacy-policy/" target="_blank">обработку персональных данных</a>
                            и принимаю условия 
                            <a href="/consent/" target="_blank">пользовательского соглашения</a>
                        </span>
                    </label>
                    <span class="form-error"></span>
                </div>
                
                <button type="submit" class="btn btn--primary btn--full" id="contactSubmitBtn">
                    <span class="btn-text">Отправить заявку</span>
                    <span class="btn-loader" style="display: none;">Отправка...</span>
                </button>
                
                <div class="form-status" id="contactFormStatus"></div>
            </form>
            
        </div>
    </div>
</section>