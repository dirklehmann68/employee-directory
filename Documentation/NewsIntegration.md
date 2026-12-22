# News integration in Employee Directory 1.6.0

[Back to the English README](../README.md)

## Purpose and requirements

This project-specific example demonstrates how the News extension (`georgringer/news`) can be used within a regular SHOW view with embedded page content. News is not a dependency of Employee Directory. A working News installation, separate LIST and SHOW plugins, correctly configured page links, and a suitable rendering configuration are required. This guide is based on the tested DDEV configuration; it does not guarantee compatibility with all versions of News.

## 1. Configure pages and News

* Set up a content source page with a News plugin for list and detail views (or configure the combined output according to the installed News version).
* Configure the News record storage location and, if applicable, categories and pagination.
* Set the News detail page and back-link page to the Employee Directory SHOW page. In this example, that page has the UID **4**.
* Select the content source page in the employee record and enable "Use page content".
* The News detail page determination setting used in this example is `flexform, siteSettings, categories, default`. Other settings require an adjustment to the condition in the Item partial.

The UID 4 must be adjusted in TypoScript, Item.html, and Detail.html. News items are associated with employees through the News configuration on the content source page, not automatically by Employee Directory.

## 2. Create template overrides

Copy the following files from the **installed** version of News into the project-specific structure. Do not edit vendor files.

```text
public/fileadmin/employee-directory/news/
├── Partials/List/Item.html
├── Partials/List/Pagination.html
└── Templates/News/Detail.html
```

The paths are relative to the public web directory. Adjust them if your project uses a different structure. Priority 100 must take precedence over other overrides.

## 3. Add TypoScript

Add the following block to the project's active TypoScript configuration. The PAGE object from the test installation is deliberately omitted: the existing page rendering remains unchanged. The template overrides are restricted to the SHOW page.

```typoscript
# Employee Directory – News integration
[page["uid"] == 4]
plugin.tx_news.view.partialRootPaths.100 = fileadmin/employee-directory/news/Partials/
plugin.tx_news.view.templateRootPaths.100 = fileadmin/employee-directory/news/Templates/
[END]

# Employee Directory news parameter whitelist
lib.employeeDirectoryNewsLinkParams = COA
lib.employeeDirectoryNewsLinkParams {
    if {
        value = 0
        isGreaterThan.cObject =< lib.employeeDirectoryValidatedEmployee
    }

    10 = TEXT
    10.value = &tx_employeedirectory_employeedetail[action]=show&tx_employeedirectory_employeedetail[controller]=Employee

    20 = TEXT
    20 {
        cObject =< lib.employeeDirectoryValidatedEmployee
        wrap = &tx_employeedirectory_employeedetail[employee]=|
    }
}

# Preserve the news pagination context
lib.employeeDirectoryNewsLinkParams.30 = TEXT
lib.employeeDirectoryNewsLinkParams.30 {
    if {
        value = 1
        isGreaterThan.cObject =< lib.employeeDirectoryValidatedCurrentPage
    }
    cObject =< lib.employeeDirectoryValidatedCurrentPage
    wrap = &tx_news_pi1[currentPage]=|
}

# Employee Directory pagination context
lib.employeeDirectoryPaginationEmployee = TEXT
lib.employeeDirectoryPaginationEmployee {
    cObject =< lib.employeeDirectoryValidatedEmployee
}

lib.employeeDirectoryPaginationNews = TEXT
lib.employeeDirectoryPaginationNews {
    cObject =< lib.employeeDirectoryValidatedNews
}

# Employee Directory query parameter validation
lib.employeeDirectoryPositiveIntegerFormat {
    replacement {
        10 {
            search = /\A(?![1-9][0-9]{0,9}\z)[\s\S]*\z/
            replace = 0
            useRegExp = 1
        }
    }
}

lib.employeeDirectoryValidatedEmployee = TEXT
lib.employeeDirectoryValidatedEmployee {
    data = request:queryParams|tx_employeedirectory_employeedetail|employee

    stdWrap < lib.employeeDirectoryPositiveIntegerFormat

    if {
        isTrue < lib.employeeDirectoryPositiveIntegerFormat
        isTrue.data = request:queryParams|tx_employeedirectory_employeedetail|employee

        value = 4294967296

        isLessThan < lib.employeeDirectoryPositiveIntegerFormat
        isLessThan.data = request:queryParams|tx_employeedirectory_employeedetail|employee
    }

    intval = 1
}

lib.employeeDirectoryValidatedNews < lib.employeeDirectoryValidatedEmployee
lib.employeeDirectoryValidatedNews {
    data = request:queryParams|tx_news_pi1|news
    if.isTrue.data = request:queryParams|tx_news_pi1|news
    if.isLessThan.data = request:queryParams|tx_news_pi1|news
}

lib.employeeDirectoryValidatedCurrentPage < lib.employeeDirectoryValidatedEmployee
lib.employeeDirectoryValidatedCurrentPage {
    data = request:queryParams|tx_news_pi1|currentPage
    if.isTrue.data = request:queryParams|tx_news_pi1|currentPage
    if.isLessThan.data = request:queryParams|tx_news_pi1|currentPage
    if.value = 2147483648
}
```

The validation accepts positive decimal integers without leading zeros and with a maximum of ten digits; employee and news UIDs must be less than 4294967296, and the pagination page number must be less than 2147483648. Invalid values are not passed on as valid IDs. This validation does not replace record access checks. Query parameters are not carried over indiscriminately.

## 4. Modify Item.html

Add the following initialization before the article markup:

```html
<f:variable name="edNewsLinkConfiguration" value="{}" />
<f:if condition="{newsItem.type} == 0 && {settings.detailPid} == 4 && {settings.detailPidDetermination} == 'flexform, siteSettings, categories, default'">
    <f:variable name="edNewsLinkConfiguration" value="{'additionalParams.': {append: '< lib.employeeDirectoryNewsLinkParams'}}" />
</f:if>
```

Add the attribute `configuration="{edNewsLinkConfiguration}"` to each of the four existing `n:link` calls for the title, preview image, placeholder image, and read-more link. Example:

```html
<n:link newsItem="{newsItem}" settings="{settings}" configuration="{edNewsLinkConfiguration}" title="{newsItem.title}" itemprop="url">
    <span itemprop="headline">{newsItem.title}</span>
</n:link>
```

The condition restricts the additional configuration to regular news records (type 0) with the intended detail page configuration. External and internal link types are not indiscriminately rewritten.

## 5. Modify Pagination.html

Add the following at the beginning of the partial:

```html
<f:variable name="edEmployeeUid" value="{f:cObject(typoscriptObjectPath: 'lib.employeeDirectoryPaginationEmployee')}" />
<f:variable name="edNewsUid" value="{f:cObject(typoscriptObjectPath: 'lib.employeeDirectoryPaginationNews')}" />

<f:variable name="edPaginationParams" value="{}" />
<f:if condition="{edEmployeeUid} > 0">
    <f:then>
        <f:if condition="{edNewsUid} > 0">
            <f:then>
                <f:variable name="edPaginationParams" value="{tx_employeedirectory_employeedetail: {action: 'show', controller: 'Employee', employee: edEmployeeUid}, tx_news_pi1: {news: edNewsUid}}" />
            </f:then>
            <f:else>
                <f:variable name="edPaginationParams" value="{tx_employeedirectory_employeedetail: {action: 'show', controller: 'Employee', employee: edEmployeeUid}}" />
            </f:else>
        </f:if>
    </f:then>
    <f:else>
        <f:if condition="{edNewsUid} > 0">
            <f:then>
                <f:variable name="edPaginationParams" value="{tx_news_pi1: {news: edNewsUid}}" />
            </f:then>
        </f:if>
    </f:else>
</f:if>
```

Add `additionalParams:edPaginationParams` to the existing `f:uri.action` calls for the previous, numbered, and next pages. If the first- and last-page links are enabled in the template being used, add the parameter to those calls as well.

```html
<a href="{f:uri.action(action:actionName, arguments:{currentPage: page},additionalParams:edPaginationParams)}">{page}</a>
```

The new page number is determined by the respective pagination link; the employee ID and, if applicable, the news ID are preserved.

## 6. Modify Detail.html

Add the following immediately before the existing back-link block:

```html
		<f:variable name="edBackParams" value="{}" />
		<f:if condition="{settings.backPid} == 4">
			<f:variable name="edEmployeeUid" value="{f:cObject(typoscriptObjectPath: 'lib.employeeDirectoryValidatedEmployee')}" />
			<f:variable name="edCurrentPage" value="{f:cObject(typoscriptObjectPath: 'lib.employeeDirectoryValidatedCurrentPage')}" />
			<f:if condition="{edEmployeeUid} > 0">
				<f:variable name="edBackParams" value="{tx_employeedirectory_employeedetail: {action: 'show', controller: 'Employee', employee: edEmployeeUid}}" />
				<f:if condition="{edCurrentPage} > 1">
					<f:variable name="edBackParams" value="{tx_employeedirectory_employeedetail: {action: 'show', controller: 'Employee', employee: edEmployeeUid}, tx_news_pi1: {currentPage: edCurrentPage}}" />
				</f:if>
			</f:if>
		</f:if>
```

Add the additional parameters to the existing back link:

```html
<f:link.page pageUid="{settings.backPid}" additionalParams="{edBackParams}">
    <f:translate key="back-link" />
</f:link.page>
```

The back link preserves the employee context and, if the page number is greater than 1, the previous pagination page. The news ID is deliberately omitted so that the news list can be displayed again. If the back-link page does not match or no valid employee ID is available, the additional parameter list remains empty.

## 7. Functional testing

After flushing the TYPO3 caches, check the following in your installation:

- Open an employee profile with an embedded news list.
- Check the title, image, and read-more link of a news item.
- Open another page of the paginated news list and select a news item.
- Verify that the back link returns to the news list within the same employee profile and restores the previous pagination page.
- Check regular News pages outside the SHOW page.
- Check invalid or missing parameters, access restrictions, and language versions.
- When using Route Enhancers, verify that the required parameters are available in the request and that links are generated correctly.

## Limitations

The example configuration uses the namespace `tx_employeedirectory_employeedetail` of the standalone SHOW plugin and the News namespace `tx_news_pi1`. It is not intended for use without modification with the combined Employee Directory plugin. Detail page determination and template structure may vary between News versions. Other News navigation links (such as previous/next news item or related news) are not extended to preserve the employee context in this example. News can generate its own page titles and SEO metadata; their interaction must be checked separately. Numeric parameter validation does not constitute an access authorization check. General compatibility with third-party plugins is not guaranteed.
