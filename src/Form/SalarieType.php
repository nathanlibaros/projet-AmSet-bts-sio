<?php

namespace App\Form;

use App\Entity\Competence;
use App\Entity\Salarie;
use App\Entity\Site;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TelType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SalarieType extends AbstractType
{
    public function __construct(private readonly RequestStack $requestStack)
    {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $langue = $this->requestStack->getCurrentRequest()?->getLocale() ?? 'fr';

        $builder
            ->add('civilite', ChoiceType::class, [
                'label' => 'champ.civilite',
                // La valeur enregistrée reste en français (contrainte de la base),
                // seul le libellé affiché est traduit.
                'choices' => ['civilite.monsieur' => 'Monsieur', 'civilite.madame' => 'Madame'],
                'expanded' => true,
            ])
            // Les attributs HTML ci-dessous bloquent les saisies évidentes côté
            // navigateur ; la vraie validation reste celle de l'entité, côté serveur.
            ->add('nom', null, [
                'label' => 'champ.nom',
                'attr' => ['maxlength' => 50, 'autocomplete' => 'family-name'],
            ])
            ->add('prenom', null, [
                'label' => 'champ.prenom',
                'attr' => ['maxlength' => 50, 'autocomplete' => 'given-name'],
            ])
            ->add('email', EmailType::class, [
                'label' => 'champ.email',
                'attr' => ['maxlength' => 150, 'autocomplete' => 'off'],
            ])
            ->add('telephone', TelType::class, [
                'label' => 'champ.telephone',
                'required' => false,
                'attr' => ['maxlength' => 20, 'inputmode' => 'tel', 'autocomplete' => 'off', 'placeholder' => '06 12 34 56 78'],
            ])
            ->add('adresse', null, [
                'label' => 'champ.adresse',
                'attr' => ['maxlength' => 150, 'autocomplete' => 'off'],
            ])
            ->add('codePostal', null, [
                'label' => 'champ.code_postal',
                'attr' => ['maxlength' => 10, 'autocomplete' => 'off'],
            ])
            ->add('ville', null, [
                'label' => 'champ.ville',
                'attr' => ['maxlength' => 50, 'autocomplete' => 'off'],
            ])
            ->add('site', EntityType::class, [
                'label' => 'champ.site',
                'class' => Site::class,
                'choice_label' => 'nom',
                'choice_translation_domain' => false,
                'placeholder' => 'champ.choisir_site',
            ])
            ->add('competences', EntityType::class, [
                'label' => 'champ.competences',
                'class' => Competence::class,
                // Libellé affiché dans la langue courante du site
                'choice_label' => fn (Competence $competence) => $competence->getLibelleTraduit($langue),
                'choice_translation_domain' => false,
                'multiple' => true,
                'expanded' => true,
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Salarie::class,
        ]);
    }
}
