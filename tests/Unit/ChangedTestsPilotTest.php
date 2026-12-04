<?php

declare(strict_types=1);

// Temporary: exercises the changed-tests report, and is reverted before merge.
it('turns on the changed-tests report', function (): void {
    // Expect the input on the call to the shared chain
    expect((string) file_get_contents(dirname(__DIR__, 2).'/.github/workflows/ci.yml'))->toContain('changed-tests: true');
});
