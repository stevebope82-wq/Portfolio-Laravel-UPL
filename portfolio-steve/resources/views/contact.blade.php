@extends('app')

@section('title', 'Contactez-moi')

@section('content')
    <section class="contact-page">
        <div class="section-title-centered">
            <span class="badge">CONTACT</span>
            <h2>Travaillons <span>Ensemble</span></h2>
            <p>Vous avez un projet en tête ou une question ? N'hésitez pas à m'écrire.</p>
        </div>

        <div class="contact-container">
            <div class="contact-info">
                <div class="info-item">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <h4>Email</h4>
                        <p>contact@stevebope.cd</p>
                    </div>
                </div>
                <div class="info-item">
                    <i class="fas fa-phone"></i>
                    <div>
                        <h4>Téléphone</h4>
                        <p>+243 843 142 301</p>
                    </div>
                </div>
                <div class="info-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <h4>Localisation</h4>
                        <p>Lubumbashi, Haut-Katanga, RDC</p>
                    </div>
                </div>
            </div>

            <form action="{{ url('/contact') }}" method="POST" class="contact-form">
    @csrf <input type="text" name="name" placeholder="Votre Nom" required>
    <input type="email" name="email" placeholder="Votre Email" required>
    <textarea name="message" placeholder="Votre Message" required></textarea>
    
    <button type="submit">ENVOYER LE MESSAGE</button>
</form>
        </div>
    </section>
@endsection