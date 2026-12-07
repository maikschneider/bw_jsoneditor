<?php

declare(strict_types=1);

namespace Blueways\BwJsoneditorTest\Acceptance\Backend;

use Blueways\BwJsoneditorTest\Acceptance\Support\AcceptanceTester;
use Facebook\WebDriver\WebDriverKeys;

/**
 * The parent record renders no JSON editor itself, so the editors of its inline children are only loaded via AJAX
 */
final class InlineJsonEditorCest
{
    private const PARENT_UID = 2;
    private const INLINE_CONTAINER_SELECTOR = '[id="data-1-tt_content-2-json_children"]';

    public function _before(AcceptanceTester $I): void
    {
        // Inline records remember their expanded state per user: start without any previously opened child
        $I->updateInDatabase('tt_content', ['deleted' => 1], ['json_parent' => self::PARENT_UID]);
        $I->loginAsAdmin();
    }

    public function canEditJsonOfExistingInlineRecord(AcceptanceTester $I): void
    {
        $childUid = $I->haveInDatabase('tt_content', [
            'pid' => 1,
            'CType' => 'textmedia',
            'header' => 'Inline Child',
            'json_parent' => self::PARENT_UID,
        ]);
        $this->openParentRecord($I);

        $this->clickCentered($I, '[aria-controls="data-1-tt_content-2-json_children-tt_content-' . $childUid . '_fields"]');
        $this->typeIntoEditor($I, '[data-formengine-input-name="data[tt_content][' . $childUid . '][json]"]', '42');
        $this->save($I);

        $I->canSeeInDatabase('tt_content', ['uid' => $childUid, 'json' => '42']);
    }

    public function canEditJsonOfNewInlineRecord(AcceptanceTester $I): void
    {
        $this->openParentRecord($I);

        $this->clickCentered($I, self::INLINE_CONTAINER_SELECTOR . ' button.t3js-create-new-button:not([data-record-uid])');
        $this->typeIntoEditor($I, '[data-formengine-input-name^="data[tt_content][NEW"][data-formengine-input-name$="[json]"]', '7');
        $this->save($I);

        $I->canSeeInDatabase('tt_content', ['json_parent' => self::PARENT_UID, 'deleted' => 0, 'json' => '7']);
    }

    private function openParentRecord(AcceptanceTester $I): void
    {
        $I->amOnPage('/typo3/record/edit?edit[tt_content][' . self::PARENT_UID . ']=edit');
        $I->switchToContentFrame();
        $I->waitForElement(self::INLINE_CONTAINER_SELECTOR, 10);
    }

    private function typeIntoEditor(AcceptanceTester $I, string $editorSelector, string $value): void
    {
        $contentSelector = $editorSelector . ' .cm-content';
        $I->waitForElement($contentSelector, 10);
        // Send the keys without clicking: an expanding inline record still moves the editor and intercepts clicks
        $I->pressKey($contentSelector, [WebDriverKeys::CONTROL, 'a'], $value);
        // The editor propagates changes to the hidden input debounced
        $I->waitForJS(
            'const name = document.querySelector(' . json_encode($editorSelector) . ').dataset.formengineInputName;'
            . 'return document.querySelector(`input[name="${name}"]`).value === ' . json_encode($value) . ';',
            5
        );
    }

    private function save(AcceptanceTester $I): void
    {
        $this->clickCentered($I, 'button[name="_savedok"]');
        $I->wait(2);
        $I->waitForElement(self::INLINE_CONTAINER_SELECTOR, 10);
    }

    /**
     * WebDriver's scrollTo() leaves elements unclickable in the TYPO3 v14 backend
     */
    private function clickCentered(AcceptanceTester $I, string $selector): void
    {
        $I->waitForElement($selector, 10);
        $I->executeJS('document.querySelector(arguments[0]).scrollIntoView({block: "center", behavior: "instant"})', [$selector]);
        $I->click($selector);
    }
}
