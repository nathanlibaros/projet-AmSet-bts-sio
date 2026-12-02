/*
 * Fiche salarié : aides à la saisie.
 *
 *  1. l'email est proposé à partir du prénom, du nom et du site
 *     (règle interne d'Amset : prenom.nom@amset.<domaine du pays>) ;
 *  2. l'indicatif téléphonique est pré-rempli selon le site ;
 *  3. la ville est complétée à partir du code postal, via l'API publique
 *     zippopotam.us (appel AJAX). Si l'API ne répond pas, la saisie
 *     manuelle reste possible : ce n'est qu'un confort.
 */

// Correspondance entre les sites d'Amset et les informations de leur pays.
const PAYS_PAR_SITE = {
    'Paris':      { domaine: 'fr', indicatif: '+33',  code: 'fr' },
    'Madrid':     { domaine: 'es', indicatif: '+34',  code: 'es' },
    'Montréal':   { domaine: 'ca', indicatif: '+1',   code: 'ca' },
    'Casablanca': { domaine: 'ma', indicatif: '+212', code: null }, // non couvert par l'API
};

/** Retire les accents, la ponctuation et les espaces d'un nom pour en faire un email. */
function nettoyer(valeur) {
    return valeur
        .normalize('NFD').replace(/[̀-ͯ]/g, '') // é -> e
        .toLowerCase()
        .replace(/['’]/g, '')
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '');
}

document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('#form-salarie');
    if (!form) {
        return;
    }

    const champ = (nom) => form.querySelector(`[name$="[${nom}]"]`);
    const nom = champ('nom');
    const prenom = champ('prenom');
    const email = champ('email');
    const telephone = champ('telephone');
    const codePostal = champ('codePostal');
    const ville = champ('ville');
    const site = champ('site');

    /** Informations du pays du site actuellement sélectionné.
     *  La comparaison ignore les accents et la casse : « Montréal » dans la
     *  base et « Montreal » dans le tableau ci-dessus donnent le même site. */
    const paysDuSite = () => {
        const libelle = site?.options[site.selectedIndex]?.text ?? '';
        const cherche = nettoyer(libelle);

        for (const [nomSite, infos] of Object.entries(PAYS_PAR_SITE)) {
            if (nettoyer(nomSite) === cherche) {
                return infos;
            }
        }
        return null;
    };

    // ----- 1. Proposition d'email ---------------------------------------
    // On ne remplace jamais une adresse saisie à la main : on ne réécrit que
    // le champ vide ou la valeur que l'on a proposée au coup précédent.
    let emailPropose = '';

    const proposerEmail = () => {
        if (!email || !nom || !prenom) {
            return;
        }
        const pays = paysDuSite();
        const g = nettoyer(prenom.value), f = nettoyer(nom.value);

        if (!g || !f || !pays) {
            return;
        }

        // On n'écrase pas une adresse saisie à la main : seulement le champ vide,
        // notre proposition précédente, ou une proposition laissée incomplète.
        const debut = `${g}.${f}@`;
        const modifiable = email.value === ''
            || email.value === emailPropose
            || email.value.startsWith(debut);

        if (!modifiable) {
            return;
        }

        emailPropose = `${g}.${f}@amset.${pays.domaine}`;
        email.value = emailPropose;
    };

    [nom, prenom].forEach((c) => c?.addEventListener('input', proposerEmail));


    // ----- 2. Indicatif téléphonique ------------------------------------
    const proposerIndicatifSiVide = () => {
        const pays = paysDuSite();
        if (!telephone || !pays) {
            return;
        }
        if (telephone.value.trim() === '' || /^\+\d{1,4}\s*$/.test(telephone.value)) {
            telephone.value = pays.indicatif + ' ';
        }
    };

    // ----- 3. Ville à partir du code postal (API) ------------------------
    const completerVille = async () => {
        const pays = paysDuSite();
        const cp = codePostal?.value.trim();

        if (!ville || !cp || !pays?.code) {
            return;
        }
        if (ville.value.trim() !== '') {
            return; // on ne touche pas à une ville déjà saisie
        }

        try {
            const reponse = await fetch(`https://api.zippopotam.us/${pays.code}/${encodeURIComponent(cp)}`, {
                signal: AbortSignal.timeout(4000),
            });

            if (!reponse.ok) {
                return; // code postal inconnu : on laisse l'utilisateur saisir
            }

            const data = await reponse.json();
            const trouvee = data.places?.[0]?.['place name'];

            if (trouvee) {
                ville.value = trouvee;
            }
        } catch (e) {
            // API injoignable (pas de réseau, service indisponible) :
            // la saisie manuelle prend le relais, rien à signaler.
        }
    };

    codePostal?.addEventListener('change', completerVille);
    site?.addEventListener('change', () => {
        proposerEmail();
        proposerIndicatifSiVide();
        completerVille();
    });

    // Site déjà choisi au chargement (modification d'une fiche) :
    // on pose seulement l'indicatif si le téléphone est vide.
    if (site?.value) {
        proposerIndicatifSiVide();
    }
});
