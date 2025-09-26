@php($apiKey = config('services.google.maps_api_key'))
@if($apiKey)
    <script async defer src="https://maps.googleapis.com/maps/api/js?key={{ $apiKey }}&libraries=places&v=weekly"></script>
    <script>
        window.addEventListener('load', () => {
            const init = () => {
                const input = document.querySelector('[name="address_no"]');
                if (!input || !window.google || !google.maps?.places) return;
                const autocomplete = new google.maps.places.Autocomplete(input, {
                    fields: ['address_components', 'formatted_address'],
                    componentRestrictions: { country: 'au' },
                    types: ['address'],
                });
                autocomplete.addListener('place_changed', () => {
                    const place = autocomplete.getPlace();
                    if (!place.address_components) return;
                    const parts = { street_number: '', route: '', locality: '', administrative_area_level_1: '', postal_code: '' };
                    for (const comp of place.address_components) {
                        const type = comp.types[0];
                        if (parts.hasOwnProperty(type)) parts[type] = comp.long_name;
                    }
                    const street = [parts.street_number, parts.route].filter(Boolean).join(' ');
                    const suburb = parts.locality;
                    const state = parts.administrative_area_level_1;
                    const postcode = parts.postal_code;
                    const set = (name, value) => {
                        const el = document.querySelector(`[name="${name}"]`);
                        if (el) el.value = value || '';
                        el?.dispatchEvent(new Event('input', { bubbles: true }));
                        el?.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                    set('address_no', street);
                    set('address_suburb', suburb);
                    set('address_state', state);
                    set('address_postcode', postcode);
                });
            };
            // Filament SPA: re-init after page navigation
            init();
            document.addEventListener('filament::page-navigated', init);
        });
    </script>
@endif


