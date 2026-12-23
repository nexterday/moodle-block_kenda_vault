@block @block_kenda_vault
Feature: Reach other places from a block with links
  In order to get to the library and other places quickly
  As a person on the site
  I need links to them

  Background:
    Given the following "blocks" exist:
      | blockname   | contextlevel | reference | pagetypepattern | defaultregion |
      | kenda_vault | System       | 1         | site-index      | side-pre      |
    And the following config values are set as admin:
      | enablemyhome | 1 |
    And I log in as "admin"

  Scenario: The site has links for all blocks
    Given I navigate to "Plugins > Blocks > Quick links" in site administration
    And I set the field "Links of the site" to "Library"
    And I press "Save changes"
    And I should see "Check line 1."
    When I set the field "Links of the site" to "All courses|/course/index.php|fa-book"
    And I press "Save changes"
    And I am on site homepage
    And I click on "All courses" "link" in the "Quick links" "block"
    Then I should see "Search courses"
