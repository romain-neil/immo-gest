<?php
namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class PropertyType extends AbstractType {

	public function buildForm(FormBuilderInterface $builder, array $options): void {
		$builder
			->add('price', MoneyType::class, [
				'label' => 'Prix',
				'divisor' => 100
			])
			->add('surface', NumberType::class, [
				'label' => 'Surface'
			])
			->add('datePurchase', DateType::class, [
				'label' => "Date d'achat",
				'widget' => 'single_text'
			])
			->add('location', TextType::class, [
				'label' => 'Localisation'
			])
			->add('isNew', CheckboxType::class, [
				'label' => 'Nouvelle propriété',
				'required' => false
			]);
	}

	public function configureOptions(OptionsResolver $resolver): void {
		$resolver->setDefaults([
			'inherit_data' => true
		]);
	}

}
