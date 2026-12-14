<?php

namespace App\Support;

/** Fotos y videos del sitio publico que se pueden cambiar desde admin.<dominio>. */
class SiteMediaSlots
{
    /**
     * slot => [tipo, archivo por defecto, [etiqueta EN, etiqueta ES], [donde se usa EN, ES]]
     *
     * @return array<string, array{0: string, 1: string, 2: array{0: string, 1: string}, 3: array{0: string, 1: string}}>
     */
    public static function all(): array
    {
        $i = '/assets/site/images/';
        $v = '/assets/site/videos/';

        return [
            'truckside-logo' => ['image', $i.'truckside-logo.png', ['Logo', 'Logo'], ['Header and footer (transparent PNG, light text)', 'Encabezado y pie (PNG transparente, texto claro)']],
            'og-image' => ['image', $i.'services-hero-truck.jpg', ['Social sharing image', 'Imagen al compartir en redes'], ['Preview when the site is shared (best: 1200×630)', 'Vista previa al compartir el sitio (ideal: 1200×630)']],
            'hero-home' => ['video', $v.'hero-home.mp4', ['Home hero video', 'Video de portada'], ['Background video at the top of Home (MP4, short loop)', 'Video de fondo en la parte superior del inicio (MP4, ciclo corto)']],
            'cta-home' => ['video', $v.'cta-home.mp4', ['Home closing video', 'Video de cierre del inicio'], ['Background video of the final call to action on Home', 'Video de fondo del llamado final del inicio']],
            'home-testimonial-driver' => ['image', $i.'home-testimonial-driver.jpg', ['Home · driver photo', 'Inicio · foto del conductor'], ['Home, first card under the hero', 'Inicio, primera tarjeta bajo la portada']],
            'home-trust-trucker' => ['image', $i.'home-trust-trucker.jpg', ['Home · trucker photo', 'Inicio · foto del camionero'], ['Home, second card under the hero', 'Inicio, segunda tarjeta bajo la portada']],
            'coverage-owner-operator' => ['image', $i.'coverage-owner-operator.jpg', ['Coverage · Owner-Operator', 'Cobertura · Dueño-operador'], ['Home, coverage tabs', 'Inicio, pestañas de cobertura']],
            'coverage-fleet' => ['image', $i.'coverage-fleet.jpg', ['Coverage · Fleet', 'Cobertura · Flota'], ['Home, coverage tabs', 'Inicio, pestañas de cobertura']],
            'coverage-cargo' => ['image', $i.'coverage-cargo.jpg', ['Coverage · Cargo', 'Cobertura · Carga'], ['Home, coverage tabs', 'Inicio, pestañas de cobertura']],
            'coverage-physical-damage' => ['image', $i.'coverage-physical-damage.jpg', ['Coverage · Physical Damage', 'Cobertura · Daño físico'], ['Home, coverage tabs', 'Inicio, pestañas de cobertura']],
            'coverage-general-liability' => ['image', $i.'coverage-general-liability.jpg', ['Coverage · General Liability', 'Cobertura · Responsabilidad general'], ['Home, coverage tabs', 'Inicio, pestañas de cobertura']],
            'coverage-workers-comp' => ['image', $i.'coverage-workers-comp.jpg', ['Coverage · Workers’ Comp', 'Cobertura · Compensación laboral'], ['Home, coverage tabs', 'Inicio, pestañas de cobertura']],
            'about-personal-advice' => ['image', $i.'about-personal-advice.webp', ['About · personal advice', 'Nosotros · asesoría personal'], ['About Us', 'Sobre nosotros']],
            'about-strategy-partner' => ['image', $i.'about-strategy-partner.jpg', ['About · strategy partner', 'Nosotros · aliado estratégico'], ['About Us', 'Sobre nosotros']],
            'about-virtual-meeting' => ['image', $i.'about-virtual-meeting.jpg', ['About · virtual meeting', 'Nosotros · reunión virtual'], ['About Us', 'Sobre nosotros']],
            'services-hero-truck' => ['image', $i.'services-hero-truck.jpg', ['Services · hero photo', 'Servicios · foto principal'], ['Services, top of the page', 'Servicios, parte superior']],
            'services-carrier-access' => ['image', $i.'services-carrier-access.jpg', ['Services · carrier access', 'Servicios · acceso a aseguradoras'], ['Services', 'Servicios']],
            'truck-services-hero' => ['image', $i.'truck-services-hero.jpg', ['Truck Services · hero photo', 'Servicios para camioneros · foto principal'], ['Truck Services, top of the page', 'Servicios para camioneros, parte superior']],
        ];
    }

    /** Slot a partir de la ruta por defecto (para convertir las vistas). */
    public static function slotForPath(string $path): ?string
    {
        foreach (static::all() as $slot => [, $default]) {
            if ($default === $path) {
                return $slot;
            }
        }

        return null;
    }
}
