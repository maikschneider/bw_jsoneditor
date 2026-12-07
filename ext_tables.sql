create table tt_content (
		json text,
		json_tree text,
		json_children int(11) unsigned DEFAULT '0' NOT NULL,
		json_parent int(11) unsigned DEFAULT '0' NOT NULL
);
