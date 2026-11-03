<?php

namespace Zebra\Sniffs\Formatting;

use PHP_CodeSniffer\Files\File;
use PHP_CodeSniffer\Sniffs\Sniff;

/**
 * Blank lines in a multi-line function call are reported unless the line after the blank is a comment - or, in a
 * call written as a comment-labelled list, the closing parenthesis, mirroring the blank after the opening one.
 *
 *      $options = array_merge(
 *
 *          // defaults
 *          $this->defaults,
 *
 *          // per-request options
 *          $options
 *
 *      );                                                                      allowed
 *
 *      $result = some_function(
 *          $first,
 *
 *          $second
 *      );                                                                      reported
 *
 * PSR2 forbids every blank line in a multi-line call; this takes the place of its EmptyLine check so that a call
 * written as a comment-labelled list of arguments reads as one. Only the call's own lines are checked: nested calls
 * are checked on their own, and the bodies of closures passed as arguments are left to the rules for functions.
 */
class CommentedEmptyLineInFunctionCallSniff implements Sniff
{
    /**
     * @return array<int,int|string>
     */
    public function register() {
        return [T_OPEN_PARENTHESIS];
    }

    /**
     * @param  File  $phpcsFile  the file being scanned
     * @param  int   $stackPtr   position of the opening parenthesis in the token stack
     *
     * @return void
     */
    public function process(File $phpcsFile, $stackPtr) {
        $tokens = $phpcsFile->getTokens();

        // only the parentheses of function calls - those of control structures, declarations and array() have an owner
        if (isset($tokens[$stackPtr]['parenthesis_owner']) || !isset($tokens[$stackPtr]['parenthesis_closer'])) {
            return;
        }

        // what comes before the parenthesis has to be something that can be called
        $callable = [T_STRING, T_VARIABLE, T_CLOSE_PARENTHESIS, T_CLOSE_SQUARE_BRACKET, T_SELF, T_STATIC, T_PARENT, T_ISSET, T_UNSET, T_EMPTY, T_EVAL, T_EXIT];
        foreach (['T_NAME_QUALIFIED', 'T_NAME_FULLY_QUALIFIED', 'T_NAME_RELATIVE'] as $name) {
            if (defined($name)) {
                $callable[] = constant($name);
            }
        }

        $previous = $phpcsFile->findPrevious(\PHP_CodeSniffer\Util\Tokens::$emptyTokens, ($stackPtr - 1), null, true);

        if ($previous === false || !in_array($tokens[$previous]['code'], $callable, true)) {
            return;
        }

        $closer = $tokens[$stackPtr]['parenthesis_closer'];

        // single-line calls cannot have blank lines
        if ($tokens[$stackPtr]['line'] === $tokens[$closer]['line']) {
            return;
        }

        // for every line between the parentheses: whether it holds anything other than whitespace, and its first token
        $has_content = [];
        $first_token = [];

        // whether the call is a comment-labelled list (a comment directly inside the call, not in a nested one)
        $labelled = false;

        for ($i = ($stackPtr + 1); $i < $closer; $i++) {
            $line = $tokens[$i]['line'];

            if (!isset($first_token[$line])) {
                $first_token[$line] = $i;
                $has_content[$line] = false;
            }

            if ($tokens[$i]['code'] !== T_WHITESPACE) {
                $has_content[$line] = true;
            }

            if (in_array($tokens[$i]['code'], [T_COMMENT, T_DOC_COMMENT_OPEN_TAG], true) && $this->belongs_to_call($tokens, $i, $stackPtr)) {
                $labelled = true;
            }
        }

        foreach ($has_content as $line => $content) {

            // lines with code, and the lines of the opening and closing parentheses
            if ($content || $line === $tokens[$stackPtr]['line'] || $line === $tokens[$closer]['line']) {
                continue;
            }

            $blank = $first_token[$line];

            // blank lines that belong to a nested call or array(), or to a closure passed as an argument
            if (!$this->belongs_to_call($tokens, $blank, $stackPtr)) {
                continue;
            }

            // allowed when the next thing after the blank line is a comment
            $next = $phpcsFile->findNext(T_WHITESPACE, ($blank + 1), $closer, true);

            if ($next !== false && in_array($tokens[$next]['code'], [T_COMMENT, T_DOC_COMMENT_OPEN_TAG], true)) {
                continue;
            }

            // and in a comment-labelled list, when it is the blank line before the closing parenthesis
            if ($next === false && $labelled) {
                continue;
            }

            $phpcsFile->addError('Empty lines are not allowed in multi-line function calls, unless followed by a comment', $blank, 'EmptyLine');
        }
    }

    /**
     * Whether the given token sits directly in the call opened at the given parenthesis, and not in a nested call,
     * array() or closure.
     *
     * @param  array<int,array<string,mixed>>  $tokens
     * @param  int                             $stackPtr  the token
     * @param  int                             $opener    the call's opening parenthesis
     *
     * @return bool
     */
    private function belongs_to_call($tokens, $stackPtr, $opener) {
        if (empty($tokens[$stackPtr]['nested_parenthesis'])) {
            return false;
        }

        // the innermost parenthesis around the token has to be the call's own
        $parentheses = array_keys($tokens[$stackPtr]['nested_parenthesis']);

        if (end($parentheses) !== $opener) {
            return false;
        }

        // a closure body opened after the call's parenthesis means the token belongs to that closure
        if (!empty($tokens[$stackPtr]['conditions'])) {
            foreach ($tokens[$stackPtr]['conditions'] as $scope => $code) {
                if ($scope > $opener && in_array($code, [T_CLOSURE, T_ANON_CLASS], true)) {
                    return false;
                }
            }
        }

        return true;
    }
}
