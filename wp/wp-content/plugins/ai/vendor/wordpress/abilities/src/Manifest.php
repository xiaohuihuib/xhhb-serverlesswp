<?php
/**
 * Canonical WordPress abilities: static ability inventory.
 *
 * @package WordPress\Abilities
 */
declare( strict_types = 1 );

namespace WordPress\Abilities;


/**
 * Static inventory of every ability shipped in this package.
 *
 * The manifest is the single source of truth for what exists and what tier
 * it is. No logic lives beyond validation-friendly accessors; consumers own
 * when the abilities are on, via the Registrar.
 * @since 0.1.0
 */
final class Manifest {

	/** Package version; never older than the newest git tag (a release branch bumps it ahead of the tag). */
	public const VERSION = '0.2.0';

	/** Experimental tier: `core-experimental/` prefix, no promises, iterating. */
	public const TIER_EXPERIMENTAL = 'experimental';

	/** Stable tier: `core/` or `wordpress/` prefix, proposed to core, schema-frozen. */
	public const TIER_STABLE = 'stable';

	/** Core tier: landed in actual WordPress; package copy is a backport. */
	public const TIER_CORE = 'core';

	/**
	 * Static-only class.
	 */
	private function __construct() {}

	/**
	 * Returns the full manifest.
	 *
	 * @return array<string, array<string, mixed>> Ability name => entry.
	 */
	public static function all(): array {
		return array(
			'core/get-site-info'                => array(
				'name'           => 'core/get-site-info',
				'class'          => Info\Get_Site_Info::class,
				'category'       => 'site',
				'tier'           => self::TIER_CORE,
				'min_wp_version' => '6.9',
				'core_since'     => '6.9',
				'requires'       => array(),
				'renamed_from'   => null,
				'proposal'       => 'https://core.trac.wordpress.org/ticket/64146',
			),
			'core/get-user-info'                => array(
				'name'           => 'core/get-user-info',
				'class'          => Info\Get_User_Info::class,
				'category'       => 'user',
				'tier'           => self::TIER_CORE,
				'min_wp_version' => '6.9',
				'core_since'     => '6.9',
				'requires'       => array(),
				'renamed_from'   => null,
				'proposal'       => 'https://core.trac.wordpress.org/ticket/64146',
			),
			'core/get-environment-info'         => array(
				'name'           => 'core/get-environment-info',
				'class'          => Info\Get_Environment_Info::class,
				'category'       => 'site',
				'tier'           => self::TIER_CORE,
				'min_wp_version' => '6.9',
				'core_since'     => '6.9',
				'requires'       => array(),
				'renamed_from'   => null,
				'proposal'       => 'https://core.trac.wordpress.org/ticket/64146',
			),
			'core/content-query'                => array(
				'name'           => 'core/content-query',
				/*
				 * `::class` resolves to the FQCN without loading the class,
				 * so the manifest may be loaded before the ability classes
				 * exist in a given build of the package.
				 */
				'class'          => Content\Content_Query::class,
				'category'       => 'content',
				'tier'           => self::TIER_CORE,
				'min_wp_version' => '6.9',
				'core_since'     => '7.2',
				'requires'       => array( 'show_in_abilities' ),
				'renamed_from'   => null,
				// WP2-flagged for human confirmation: proposal URL to verify against
				// the landed core work (wordpress-develop PR 12195) before release.
				'proposal'       => 'https://github.com/WordPress/wordpress-develop/pull/12195',
			),
			'core/settings-get'                 => array(
				'name'           => 'core/settings-get',
				'class'          => Settings\Settings_Get::class,
				'category'       => 'site',
				'tier'           => self::TIER_CORE,
				'min_wp_version' => '6.9',
				'core_since'     => '7.2',
				'requires'       => array( 'setting_show_in_abilities' ),
				'renamed_from'   => null,
				// Landed in trunk as b6512b1e8c (Trac #64605), developed in this PR.
				'proposal'       => 'https://github.com/WordPress/wordpress-develop/pull/12141',
			),
			'core/users-query'                  => array(
				'name'           => 'core/users-query',
				'class'          => Users\Users_Query::class,
				'category'       => 'user',
				'tier'           => self::TIER_CORE,
				'min_wp_version' => '6.9',
				'core_since'     => '7.2',
				'requires'       => array(),
				'renamed_from'   => null,
				// Landed in trunk as 39981fd0fe (Trac #64657), developed in this PR.
				'proposal'       => 'https://github.com/WordPress/wordpress-develop/pull/10775',
			),
			/*
			 * The write trio below is a faithful port of WordPress/ai PR #1025
			 * (author @jorgefilipecosta), on the package's dotted field paths.
			 *
			 * Tier: experimental, incubating under the `core-experimental/`
			 * prefix. Unlike the other incubating ports, the trio has already
			 * spent time one tier up: the package carried it under tier
			 * stable and the core/ prefix from the 0.1.0 release. They were
			 * returned to experimental in #33 pending finalization of the
			 * canonical forms in a WordPress release . `renamed_from` records
			 * the core/ names the 0.1.0 release carried.
			 */
			'core-experimental/content-create'  => array(
				'name'           => 'core-experimental/content-create',
				'class'          => Content\Content_Create::class,
				'category'       => 'content',
				'tier'           => self::TIER_EXPERIMENTAL,
				'min_wp_version' => '6.9',
				'core_since'     => null,
				'requires'       => array( 'show_in_abilities' ),
				'renamed_from'   => 'core/content-create',
				'proposal'       => 'https://github.com/WordPress/ai/pull/1025',
			),
			'core-experimental/content-update'  => array(
				'name'           => 'core-experimental/content-update',
				'class'          => Content\Content_Update::class,
				'category'       => 'content',
				'tier'           => self::TIER_EXPERIMENTAL,
				'min_wp_version' => '6.9',
				'core_since'     => null,
				'requires'       => array( 'show_in_abilities' ),
				'renamed_from'   => 'core/content-update',
				'proposal'       => 'https://github.com/WordPress/ai/pull/1025',
			),
			'core-experimental/content-delete'  => array(
				'name'           => 'core-experimental/content-delete',
				'class'          => Content\Content_Delete::class,
				'category'       => 'content',
				'tier'           => self::TIER_EXPERIMENTAL,
				'min_wp_version' => '6.9',
				'core_since'     => null,
				'requires'       => array( 'show_in_abilities' ),
				'renamed_from'   => 'core/content-delete',
				'proposal'       => 'https://github.com/WordPress/ai/pull/1025',
			),
			/*
			 * The media query below is a faithful port of WordPress/ai PR #1098
			 * (author @jorgefilipecosta).
			 *
			 * Tier: experimental, incubating under the `core-experimental/` prefix — the proposal
			 * below is the PR's paper trail, but the ability has NOT landed in
			 * core (`core_since` stays null and flips when core lands it), so its
			 * name and schema carry no promises yet (NAME-LIFECYCLE.md). It uses
			 * the package-authored `media` ability category (core trunk has no
			 * media category; see Categories).
			 */
			'core-experimental/media-query'     => array(
				'name'           => 'core-experimental/media-query',
				'class'          => Media\Media_Query::class,
				'category'       => 'media',
				'tier'           => self::TIER_EXPERIMENTAL,
				'min_wp_version' => '6.9',
				'core_since'     => null,
				'requires'       => array(),
				'renamed_from'   => 'wp/media-query',
				'proposal'       => 'https://github.com/WordPress/ai/pull/1098',
			),
			/*
			 * The media writes below are a faithful port of WordPress/ai PR #1104
			 * (author @jorgefilipecosta) on top of the `core-experimental/media-query` field
			 * projection: the abilities write attachments and answer with them
			 * through the query's contract, in the edit context.
			 *
			 * Tier: experimental, incubating under the `core-experimental/` prefix — the proposal
			 * below is the PR's paper trail, but the abilities have NOT landed in
			 * core (`core_since` stays null and flips when core lands them), so
			 * their names and schemas carry no promises yet (NAME-LIFECYCLE.md).
			 * They use the package-authored `media` ability category (see
			 * Categories).
			 */
			'core-experimental/media-upload'    => array(
				'name'           => 'core-experimental/media-upload',
				'class'          => Media\Media_Upload::class,
				'category'       => 'media',
				'tier'           => self::TIER_EXPERIMENTAL,
				'min_wp_version' => '6.9',
				'core_since'     => null,
				'requires'       => array(),
				'renamed_from'   => 'wp/media-upload',
				'proposal'       => 'https://github.com/WordPress/ai/pull/1104',
			),
			'core-experimental/media-update'    => array(
				'name'           => 'core-experimental/media-update',
				'class'          => Media\Media_Update::class,
				'category'       => 'media',
				'tier'           => self::TIER_EXPERIMENTAL,
				'min_wp_version' => '6.9',
				'core_since'     => null,
				'requires'       => array(),
				'renamed_from'   => 'wp/media-update',
				'proposal'       => 'https://github.com/WordPress/ai/pull/1104',
			),
			'core-experimental/media-delete'    => array(
				'name'           => 'core-experimental/media-delete',
				'class'          => Media\Media_Delete::class,
				'category'       => 'media',
				'tier'           => self::TIER_EXPERIMENTAL,
				'min_wp_version' => '6.9',
				'core_since'     => null,
				'requires'       => array(),
				'renamed_from'   => 'wp/media-delete',
				'proposal'       => 'https://github.com/WordPress/ai/pull/1104',
			),
			/*
			 * The settings update below is a faithful port of WordPress/ai PR #764
			 * (author @jorgefilipecosta) on this package's `core/settings-get`
			 * backport (PR #2): the write ability extends `Settings_Get` and
			 * reuses the exposed-settings snapshot and the read-back helper. Its
			 * PR-side `core/settings-get` companion changes (endpoint setting
			 * names, per-setting stored-value sanitizing/omission) are already
			 * in the PR #2 backport; nothing was ported for them.
			 *
			 * Tier: experimental, incubating under the `core-experimental/` prefix — the proposal
			 * below is the PR's paper trail, but the ability has NOT landed in
			 * core (`core_since` stays null and flips when core lands it), so its
			 * name and schema carry no promises yet (NAME-LIFECYCLE.md).
			 */
			'core-experimental/settings-update' => array(
				'name'           => 'core-experimental/settings-update',
				'class'          => Settings\Settings_Update::class,
				'category'       => 'site',
				'tier'           => self::TIER_EXPERIMENTAL,
				'min_wp_version' => '6.9',
				'core_since'     => null,
				'requires'       => array(),
				'renamed_from'   => 'wp/settings-update',
				'proposal'       => 'https://github.com/WordPress/ai/pull/764',
			),
			/*
			 * The user writes below are a faithful port of WordPress/ai PR #1105
			 * (author @jorgefilipecosta) on the package's `core/users-query`
			 * field projection (PR #3): written users are answered through the
			 * same contract, in the edit context. The write helpers share that
			 * projection by verbatim copy (the coreify round-trip gate keeps the
			 * Users_Query backport byte-exact), with `format_user()` gaining the
			 * write-side `$edit_context` parameter the PR's write path adds.
			 *
			 * Tier: experimental, incubating under the `core-experimental/` prefix — the proposal
			 * below is the PR's paper trail, but the abilities have NOT landed in
			 * core (`core_since` stays null and flips when core lands them), so
			 * their names and schemas carry no promises yet (NAME-LIFECYCLE.md).
			 */
			'core-experimental/user-create'     => array(
				'name'           => 'core-experimental/user-create',
				'class'          => Users\User_Create::class,
				'category'       => 'user',
				'tier'           => self::TIER_EXPERIMENTAL,
				'min_wp_version' => '6.9',
				'core_since'     => null,
				'requires'       => array(),
				'renamed_from'   => 'wp/user-create',
				'proposal'       => 'https://github.com/WordPress/ai/pull/1105',
			),
			'core-experimental/user-update'     => array(
				'name'           => 'core-experimental/user-update',
				'class'          => Users\User_Update::class,
				'category'       => 'user',
				'tier'           => self::TIER_EXPERIMENTAL,
				'min_wp_version' => '6.9',
				'core_since'     => null,
				'requires'       => array(),
				'renamed_from'   => 'wp/user-update',
				'proposal'       => 'https://github.com/WordPress/ai/pull/1105',
			),
			'core-experimental/user-delete'     => array(
				'name'           => 'core-experimental/user-delete',
				'class'          => Users\User_Delete::class,
				'category'       => 'user',
				'tier'           => self::TIER_EXPERIMENTAL,
				'min_wp_version' => '6.9',
				'core_since'     => null,
				'requires'       => array(),
				'renamed_from'   => 'wp/user-delete',
				'proposal'       => 'https://github.com/WordPress/ai/pull/1105',
			),
			/*
			 * The terms query below is a faithful port of WordPress/ai PR #1099
			 * (author @jorgefilipecosta).
			 *
			 * Tier: experimental, incubating under the `core-experimental/` prefix — the proposal
			 * below is the PR's paper trail, but the ability has NOT landed in
			 * core (`core_since` stays null and flips when core lands it), so its
			 * name and schema carry no promises yet (NAME-LIFECYCLE.md). Its
			 * `content` category is core-registered (the package declares it on
			 * pre-7.2 hosts), and the taxonomy opt-in `show_in_abilities` is
			 * native on 7.2+ and polyfilled on 6.9-7.1.
			 */
			'core-experimental/terms-query'     => array(
				'name'           => 'core-experimental/terms-query',
				'class'          => Terms\Terms_Query::class,
				'category'       => 'content',
				'tier'           => self::TIER_EXPERIMENTAL,
				'min_wp_version' => '6.9',
				'core_since'     => null,
				'requires'       => array( 'taxonomy_show_in_abilities' ),
				'renamed_from'   => 'wp/terms-query',
				'proposal'       => 'https://github.com/WordPress/ai/pull/1099',
			),
			/*
			 * The term writes below are a faithful port of WordPress/ai PR #1103
			 * (author @jorgefilipecosta) on top of the `core-experimental/terms-query` field
			 * projection (PR #10): the abilities write terms of the same exposed
			 * taxonomies and answer with them through the same contract, limited
			 * by `fields`; a delete returns the deleted term under `previous`,
			 * and a delete only runs with `force` because terms cannot be trashed.
			 * The `taxonomy` input is an optional guard on update and delete, and
			 * the default category is not protected by any code of its own: core's
			 * capability mapping denies `delete_term` against the term named by
			 * the `default_{$taxonomy}` option, and `wp_delete_term()` refuses it.
			 * The write helpers share the projection by verbatim copy (the
			 * media-write sharing pattern, as Terms_Query is a hand-authored core-experimental/*
			 * class), with `private` relaxed to `protected` at the copy site.
			 *
			 * Tier: experimental, incubating under the `core-experimental/` prefix — the proposal
			 * below is the PR's paper trail, but the abilities have NOT landed in
			 * core (`core_since` stays null and flips when core lands them), so
			 * their names and schemas carry no promises yet (NAME-LIFECYCLE.md).
			 * Their `content` category is core-registered (the package declares
			 * it on pre-7.2 hosts), and the taxonomy opt-in they ride is the
			 * `taxonomy_show_in_abilities` support feature, as for the query.
			 */
			'core-experimental/term-create'     => array(
				'name'           => 'core-experimental/term-create',
				'class'          => Terms\Term_Create::class,
				'category'       => 'content',
				'tier'           => self::TIER_EXPERIMENTAL,
				'min_wp_version' => '6.9',
				'core_since'     => null,
				'requires'       => array( 'taxonomy_show_in_abilities' ),
				'renamed_from'   => 'wp/term-create',
				'proposal'       => 'https://github.com/WordPress/ai/pull/1103',
			),
			'core-experimental/term-update'     => array(
				'name'           => 'core-experimental/term-update',
				'class'          => Terms\Term_Update::class,
				'category'       => 'content',
				'tier'           => self::TIER_EXPERIMENTAL,
				'min_wp_version' => '6.9',
				'core_since'     => null,
				'requires'       => array( 'taxonomy_show_in_abilities' ),
				'renamed_from'   => 'wp/term-update',
				'proposal'       => 'https://github.com/WordPress/ai/pull/1103',
			),
			'core-experimental/term-delete'     => array(
				'name'           => 'core-experimental/term-delete',
				'class'          => Terms\Term_Delete::class,
				'category'       => 'content',
				'tier'           => self::TIER_EXPERIMENTAL,
				'min_wp_version' => '6.9',
				'core_since'     => null,
				'requires'       => array( 'taxonomy_show_in_abilities' ),
				'renamed_from'   => 'wp/term-delete',
				'proposal'       => 'https://github.com/WordPress/ai/pull/1103',
			),
		);
	}

	/**
	 * Returns a single manifest entry by ability name.
	 *
	 * @param string $name The ability name, including its tier prefix.
	 * @return array<string, mixed>|null The entry, or null when the name is not in the manifest.
	 */
	public static function get( string $name ): ?array {
		$all = self::all();

		return isset( $all[ $name ] ) ? $all[ $name ] : null;
	}

	/**
	 * Returns the manifest ability names, in manifest order.
	 *
	 * @return list<string>
	 */
	public static function names(): array {
		return array_keys( self::all() );
	}
}
