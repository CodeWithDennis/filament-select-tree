<?php

use CodeWithDennis\FilamentSelectTree\SelectTree;

function selectTreeWithItems(): SelectTree
{
    return SelectTree::make('category')->getTreeUsing([
        ['name' => 'Software', 'value' => '1', 'children' => []],
        ['name' => 'Hardware', 'value' => '2', 'children' => []],
    ]);
}

it('prepends and appends a single item', function () {
    $tree = selectTreeWithItems()
        ->prepend(['name' => 'Uncategorized', 'value' => -1])
        ->append(['name' => 'Archived', 'value' => -2])
        ->getTree();

    expect($tree->pluck('name')->all())->toBe(['Uncategorized', 'Software', 'Hardware', 'Archived'])
        ->and($tree->first()['value'])->toBe('-1')
        ->and($tree->last()['value'])->toBe('-2');
});

it('prepends and appends a list of items in the given order', function () {
    $tree = selectTreeWithItems()
        ->prepend([
            ['name' => 'Uncategorized', 'value' => -1],
            ['name' => 'Unassigned', 'value' => -2],
        ])
        ->append([
            ['name' => 'Archived', 'value' => -3],
            ['name' => 'Deleted', 'value' => -4],
        ])
        ->getTree();

    expect($tree->pluck('name')->all())->toBe(['Uncategorized', 'Unassigned', 'Software', 'Hardware', 'Archived', 'Deleted'])
        ->and($tree->pluck('value')->all())->toBe(['-1', '-2', '1', '2', '-3', '-4']);
});

it('accepts a closure that returns a list of items', function () {
    $tree = selectTreeWithItems()
        ->prepend(fn () => [
            ['name' => 'Uncategorized', 'value' => -1],
            ['name' => 'Unassigned', 'value' => -2],
        ])
        ->getTree();

    expect($tree->pluck('name')->all())->toBe(['Uncategorized', 'Unassigned', 'Software', 'Hardware']);
});

it('keeps the shape of the items in the public getters', function () {
    $single = selectTreeWithItems()->prepend(['name' => 'Uncategorized', 'value' => -1]);
    $list = selectTreeWithItems()->append([['name' => 'Archived', 'value' => -2]]);

    expect($single->getPrependedItems())->toBe(['name' => 'Uncategorized', 'value' => '-1'])
        ->and($single->getAppendedItems())->toBeNull()
        ->and($list->getAppendedItems())->toBe([['name' => 'Archived', 'value' => '-2']]);
});

it('adds nothing when the items are empty', function (mixed $items) {
    $tree = selectTreeWithItems()
        ->prepend($items)
        ->append($items)
        ->getTree();

    expect($tree->pluck('name')->all())->toBe(['Software', 'Hardware']);
})->with([
    'null' => [null],
    'empty array' => [[]],
    'closure returning null' => [fn () => fn () => null],
    'closure returning an empty array' => [fn () => fn () => []],
]);

it('throws when an item is invalid', function (mixed $items) {
    selectTreeWithItems()->prepend($items)->getTree();
})->with([
    'item without name and value' => [['foo' => 'bar']],
    'list with an invalid item' => [[['name' => 'Uncategorized', 'value' => -1], ['name' => 'Missing value']]],
    'list of strings' => [['Uncategorized']],
    'closure returning a string' => [fn () => fn () => 'Uncategorized'],
])->throws(InvalidArgumentException::class, 'The provided prepend value must be an array with "name" and "value" keys.');

it('leaves the tree untouched when nothing is prepended or appended', function () {
    $tree = SelectTree::make('category')
        ->getTreeUsing(fn () => [3 => ['name' => 'Software', 'value' => '1'], 7 => ['name' => 'Hardware', 'value' => '2']])
        ->getTree();

    expect($tree->keys()->all())->toBe([3, 7]);
});
