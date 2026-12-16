<?php
/**
* @package		plg_user_regauth
* @copyright	Copyright (C) 2022-2026 RJCreations. All rights reserved.
* @license		GNU General Public License version 3 or later; see LICENSE.txt
* @since		1.5.6
*/
defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Form\Form;
use Joomla\Registry\Registry;
use Joomla\CMS\Form\FormRule;
use Joomla\Event\Event;

class JFormRuleAuthcode extends FormRule
{
	public function test(SimpleXMLElement $element, mixed $value, $group = null, ?Registry $input = null, ?Form $form = null)
	{
		$authcode = trim($value);
		if (!$authcode) return false;

		$evtobj = (object)['authcode'=>$authcode];
		$dispatcher = Factory::getApplication()->getDispatcher();
		$event = new Event('onPlgRegAuthValidate', ['subject'=>$evtobj, 'authcode'=>$authcode]);
		$dispatcher->dispatch('onPlgRegAuthValidate', $event);
		return $event->getArgument('valid', false);
	}

}
