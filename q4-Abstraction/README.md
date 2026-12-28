
 Why export() is final but formatHeader() and formatRow() are abstract

You don't want each exporter inventing its own report structure, so export() sets the order in stone with final. CSV and Markdown still get to customize how headers and rows look by implementing the abstract methods.

Interface, abstract class and trait

| Part | Role here |
|---|---|
 Exportable (interface) | A contract saying what an exporter can do. saveReport() depends only on this, so it works with any class that implements it. 
 ReportExporter is an abstract class - A shared base holding the title, date, footer and export steps. It is incomplete, so it cannot be instantiated. 
 Timestampable is a trait - A reusable method, stamp(), that any class can include, even one that is not a report exporter. 

A class can implement many interfaces and use many traits, but can extend only one class.
