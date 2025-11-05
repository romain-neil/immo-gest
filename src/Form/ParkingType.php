<?php

namespace App\Form;

use App\Entity\Parking;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ParkingType extends AbstractType {

	public function buildForm(FormBuilderInterface $builder, array $options): void {
		$builder
			->add('type', PropertyType::class, [
				'data_class' => Parking::class
			])
			->add('has_walls', CheckboxType::class, [
				'label' => 'Entouré de murs',
				'required' => false
			])
			->add('is_enclosed', CheckboxType::class, [
				'label' => 'Est enfermé',
				'required' => false
			])
			->add('is_underground', CheckboxType::class, [
				'label' => 'Est en souterrain',
				'required' => false
			])
			->add('level', IntegerType::class, [
				'label' => 'Niveau'
			]);
	}

	public function configureOptions(OptionsResolver $resolver): void {
		$resolver->setDefaults([
			'data_class' => Parking::class,
		]);
	}

}
