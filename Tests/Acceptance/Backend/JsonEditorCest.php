<?php

declare(strict_types=1);

namespace Blueways\BwJsoneditorTest\Acceptance\Backend;

use Blueways\BwJsoneditorTest\Acceptance\Support\AcceptanceTester;
use Facebook\WebDriver\Remote\RemoteWebDriver;
use Facebook\WebDriver\WebDriverKeys;

final class JsonEditorCest
{
    private const EDITOR_SELECTOR = '[data-formengine-input-name="data[tt_content][1][json]"]';
    private const HIDDEN_INPUT_SELECTOR = 'input[type="hidden"][name="data[tt_content][1][json]"]';
    private const TREE_EDITOR_SELECTOR = '[data-formengine-input-name="data[tt_content][1][json_tree]"]';

    public function _before(AcceptanceTester $I): void
    {
        $I->loginAsAdmin();
    }

    private function openEditorField(AcceptanceTester $I): void
    {
        $I->amOnPage('/typo3/record/edit?edit[tt_content][1]=edit');
        $I->switchToContentFrame();
        $I->waitForElement(self::EDITOR_SELECTOR, 10);
        $I->scrollTo(self::EDITOR_SELECTOR);
        $I->waitForElementVisible(self::EDITOR_SELECTOR, 10);
    }

    public function canSeeJsonEditorContainer(AcceptanceTester $I): void
    {
        $this->openEditorField($I);
        $I->seeElement(self::EDITOR_SELECTOR);
    }

    public function canSeeHiddenInputForJsonField(AcceptanceTester $I): void
    {
        $this->openEditorField($I);
        $I->seeElementInDOM(self::HIDDEN_INPUT_SELECTOR);
    }

    public function canSeeJsonEditorIsInitialized(AcceptanceTester $I): void
    {
        $this->openEditorField($I);
        $I->waitForElementVisible(self::EDITOR_SELECTOR . ' .jse-main', 10);
    }

    public function canSeeTextModeByDefault(AcceptanceTester $I): void
    {
        $this->openEditorField($I);
        $I->waitForElementVisible(self::EDITOR_SELECTOR . ' .jse-text-mode', 10);
    }

    public function canSetModeViaTcaOptions(AcceptanceTester $I): void
    {
        $I->updateInDatabase('tt_content', ['json_tree' => '{"hello":"world"}'], ['uid' => 1]);
        $this->openEditorField($I);

        $I->waitForElement(self::TREE_EDITOR_SELECTOR . ' .jse-tree-mode', 10);
        $I->dontSeeElementInDOM(self::TREE_EDITOR_SELECTOR . ' .jse-text-mode');
    }

    public function canSaveFalsyRootValueInTreeMode(AcceptanceTester $I): void
    {
        $I->updateInDatabase('tt_content', ['json_tree' => '1'], ['uid' => 1]);
        $this->openEditorField($I);
        $I->waitForElement(self::TREE_EDITOR_SELECTOR . ' .jse-tree-mode .jse-value', 10);
        $I->executeJS('document.querySelector(' . json_encode(self::TREE_EDITOR_SELECTOR) . ').scrollIntoView({block: "center"});');

        // A real click is intercepted by the backend layout, so start editing via DOM events
        $I->executeJS('const value = document.querySelector(' . json_encode(self::TREE_EDITOR_SELECTOR . ' .jse-value') . '); value.dispatchEvent(new MouseEvent("mousedown", {bubbles: true})); value.dispatchEvent(new MouseEvent("dblclick", {bubbles: true}));');
        $I->waitForElement(self::TREE_EDITOR_SELECTOR . ' .jse-editable-div', 5);
        $I->pressKey(self::TREE_EDITOR_SELECTOR . ' .jse-editable-div', [WebDriverKeys::CONTROL, 'a'], '0', WebDriverKeys::ENTER);

        $I->waitForJS('return document.querySelector(\'input[type="hidden"][name="data[tt_content][1][json_tree]"]\').value === \'0\';', 5);
    }

    public function canClearRootInTreeMode(AcceptanceTester $I): void
    {
        $I->updateInDatabase('tt_content', ['json_tree' => '{"hello":"world"}'], ['uid' => 1]);
        $this->openEditorField($I);
        $I->waitForElement(self::TREE_EDITOR_SELECTOR . ' .jse-tree-mode .jse-value', 10);
        $I->executeJS('document.querySelector(' . json_encode(self::TREE_EDITOR_SELECTOR) . ').scrollIntoView({block: "center"});');

        // A real click is intercepted by the backend layout, so focus the tree via DOM events and type into the active element
        $I->executeJS('document.querySelector(' . json_encode(self::TREE_EDITOR_SELECTOR . ' .jse-value') . ').dispatchEvent(new MouseEvent("mousedown", {bubbles: true}));');
        $I->executeInSelenium(static function (RemoteWebDriver $webDriver): void {
            $webDriver->getKeyboard()->sendKeys([WebDriverKeys::CONTROL, 'a'])->releaseKey(WebDriverKeys::CONTROL)->sendKeys(WebDriverKeys::DELETE);
        });

        $I->waitForJS('return document.querySelector(\'input[type="hidden"][name="data[tt_content][1][json_tree]"]\').value === \'\';', 5);
    }

    public function canSaveJsonValueAndPersistToDatabase(AcceptanceTester $I): void
    {
        $this->openEditorField($I);
        $I->waitForElementVisible(self::EDITOR_SELECTOR . ' .jse-main', 10);

        $I->pressKey(self::EDITOR_SELECTOR . ' .cm-content', [WebDriverKeys::CONTROL, 'a'], '{"foo":"bar"}');
        // The editor propagates changes to the hidden input debounced
        $I->waitForJS('return document.querySelector(' . json_encode(self::HIDDEN_INPUT_SELECTOR) . ').value === \'{"foo":"bar"}\';', 5);

        $I->scrollTo('button[name="_savedok"]');
        $I->click('button[name="_savedok"]');
        $I->wait(2);
        $I->waitForElement(self::EDITOR_SELECTOR, 10);

        $I->canSeeInDatabase('tt_content', ['uid' => 1, 'json' => '{"foo":"bar"}']);
    }

    public function canSeePrefilledValueFromDatabase(AcceptanceTester $I): void
    {
        $I->updateInDatabase('tt_content', ['json' => '{"hello":"world"}'], ['uid' => 1]);

        $this->openEditorField($I);

        $value = $I->grabValueFrom(self::HIDDEN_INPUT_SELECTOR);
        $I->assertEquals('{"hello":"world"}', $value);
    }
}
