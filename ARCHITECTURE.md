# Architecture Overview

## System Architecture Diagram

```mermaid
graph TB
    subgraph "Presentation Layer"
        Controller[AttendanceController]
        View[Blade Views]
    end
    
    subgraph "Application Layer"
        Service[AttendanceService]
        Calculator[AttendanceCalculator]
        Holiday[HolidayService]
    end
    
    subgraph "Infrastructure Layer"
        Factory[ParserFactory]
        EmlParser[EmlParser]
        ExcelParser[ExcelParser]
        TimeUtil[TimeConverter]
    end
    
    subgraph "Domain Layer"
        Attendance[Attendance Model]
        Record[AttendanceRecord Model]
        Employee[Employee Model]
        DateRange[DateRange ValueObject]
    end
    
    subgraph "Data Layer"
        DB[(Database)]
        Config[Config Files]
    end
    
    Controller --> Service
    Service --> Calculator
    Service --> Factory
    Service --> Holiday
    Calculator --> Holiday
    Calculator --> TimeUtil
    Factory --> EmlParser
    Factory --> ExcelParser
    Service --> Attendance
    Service --> Record
    Service --> Employee
    Service --> DateRange
    Holiday --> Config
    Attendance --> DB
    Record --> DB
    Employee --> DB
    Controller --> View
```

## Request Flow

```mermaid
sequenceDiagram
    participant User
    participant Controller
    participant Service
    participant Factory
    participant Parser
    participant Calculator
    participant Holiday
    participant DB
    
    User->>Controller: Upload Files
    Controller->>Service: processFiles()
    
    loop For Each File
        Service->>Factory: getParser(file)
        Factory->>Parser: canParse()?
        Parser-->>Factory: true/false
        Factory-->>Service: Parser Instance
        Service->>Parser: parse(file)
        Parser-->>Service: Parsed Data
        
        loop For Each Day
            Service->>Calculator: calculateDailyAttendance()
            Calculator->>Holiday: isHoliday(date)?
            Holiday-->>Calculator: true/false
            Calculator-->>Service: Calculated Data
        end
    end
    
    Service->>DB: saveToDatabase() [Optional]
    Service-->>Controller: Result Array
    Controller-->>User: Display Results
```

## Class Responsibility

### Controllers (Presentation)
- **AttendanceController**: Handle HTTP requests/responses only

### Services (Application Logic)
- **AttendanceService**: Orchestrate file processing workflow
- **AttendanceCalculator**: Calculate work hours, extra hours, status
- **HolidayService**: Manage holiday logic

### Parsers (Infrastructure)
- **ParserInterface**: Define parsing contract
- **ParserFactory**: Select appropriate parser
- **EmlParser**: Parse .eml files
- **ExcelParser**: Parse .xlsx/.xls files

### Models (Domain)
- **Employee**: Employee entity
- **Attendance**: Monthly attendance aggregate
- **AttendanceRecord**: Daily attendance record

### Value Objects
- **DateRange**: Immutable date range with validation

### Utilities
- **TimeConverter**: Time format conversions

## Dependency Graph

```mermaid
graph LR
    Controller --> AttendanceService
    AttendanceService --> ParserFactory
    AttendanceService --> AttendanceCalculator
    AttendanceService --> HolidayService
    AttendanceService --> Models
    AttendanceCalculator --> HolidayService
    AttendanceCalculator --> TimeConverter
    ParserFactory --> Parsers
    Parsers --> TimeConverter
    HolidayService --> Config
    Models --> Database
```

## Design Patterns Used

### 1. Strategy Pattern
**Problem**: Different file formats need different parsing logic  
**Solution**: `ParserInterface` with multiple implementations

```
ParserInterface
    ├── EmlParser
    └── ExcelParser
```

### 2. Factory Pattern
**Problem**: Need to select parser based on file type  
**Solution**: `ParserFactory` automatically selects correct parser

### 3. Service Layer Pattern
**Problem**: Business logic mixed with HTTP concerns  
**Solution**: Separate service classes for business logic

### 4. Repository Pattern
**Problem**: Direct database access in business logic  
**Solution**: Eloquent models act as repositories

### 5. Value Object Pattern
**Problem**: Date range validation scattered  
**Solution**: `DateRange` encapsulates validation

### 6. Dependency Injection
**Problem**: Hard-coded dependencies  
**Solution**: Constructor injection via Service Provider

## SOLID Principles Implementation

### Single Responsibility Principle (SRP)
Each class has ONE reason to change:
- `TimeConverter`: Only time conversion logic
- `HolidayService`: Only holiday management
- `EmlParser`: Only EML parsing
- `ExcelParser`: Only Excel parsing

### Open/Closed Principle (OCP)
Open for extension, closed for modification:
- Add new parser → Create new class implementing `ParserInterface`
- No need to modify existing parsers or factory

### Liskov Substitution Principle (LSP)
Subtypes are substitutable:
- Any `ParserInterface` implementation can replace another
- `AttendanceService` works with any parser

### Interface Segregation Principle (ISP)
Clients don't depend on unused methods:
- `ParserInterface` has only 2 methods: `canParse()` and `parse()`
- No fat interfaces

### Dependency Inversion Principle (DIP)
Depend on abstractions, not concretions:
- `AttendanceService` depends on `ParserFactory` (abstraction)
- Not on specific `EmlParser` or `ExcelParser` (concretions)

## Data Flow

### Upload Flow
```
User Upload → Controller → Service → Parser → Calculator → Models → Database
                                                                    ↓
                                                                  Session
                                                                    ↓
                                                                   View
```

### PDF Generation Flow
```
User Request → Controller → Session → PDF Generator → Download
```

## Extension Points

### Adding New File Type
1. Create `NewParser.php` implementing `ParserInterface`
2. Register in `ParserFactory` constructor
3. Done! No other changes needed

### Adding New Calculation Rule
1. Modify `AttendanceCalculator` constants
2. Update calculation logic in private methods
3. No changes to parsers or controllers

### Adding New Holiday Source
1. Modify `HolidayService` constructor
2. Load from database/API instead of config
3. No changes to calculator or service

## Testing Strategy

### Unit Tests
- Test each service independently with mocks
- Test parsers with sample files
- Test calculator with various scenarios

### Integration Tests
- Test full workflow from file upload to result
- Test database persistence

### Example Test Structure
```
tests/
├── Unit/
│   ├── AttendanceCalculatorTest.php
│   ├── TimeConverterTest.php
│   ├── EmlParserTest.php
│   └── ExcelParserTest.php
├── Feature/
│   ├── AttendanceUploadTest.php
│   └── PdfGenerationTest.php
└── fixtures/
    ├── sample.eml
    └── sample.xlsx
```

## Configuration

### Holidays
`config/attendance.php` - Centralized holiday configuration

### Work Hours
Constants in `AttendanceCalculator` or move to config

### File Upload
Laravel's default file upload configuration

## Database Schema

```mermaid
erDiagram
    EMPLOYEES ||--o{ ATTENDANCES : has
    ATTENDANCES ||--o{ ATTENDANCE_RECORDS : contains
    
    EMPLOYEES {
        bigint id PK
        string name
        string user_id
        string department
        string email
        timestamps
    }
    
    ATTENDANCES {
        bigint id PK
        bigint employee_id FK
        string department
        int month
        int year
        date date_range_start
        date date_range_end
        decimal total_extra_hours
        timestamps
    }
    
    ATTENDANCE_RECORDS {
        bigint id PK
        bigint attendance_id FK
        date date
        string weekday
        time in_time
        time out_time
        decimal worked_hours
        decimal extra_hours
        decimal holiday_hours
        boolean is_holiday
        string status
        timestamps
    }
```

## Performance Considerations

1. **File Processing**: Processes files sequentially (can be optimized with queues)
2. **Database**: Transactions used for data integrity
3. **Memory**: Large files processed in chunks
4. **Caching**: Holiday service can cache config data

## Security Considerations

1. **File Validation**: Only allowed file types (xlsx, xls, eml)
2. **Input Sanitization**: Laravel validation on all inputs
3. **SQL Injection**: Protected by Eloquent ORM
4. **XSS**: Blade template escaping

## Future Enhancements

1. **Queue Processing**: For large file batches
2. **API Endpoints**: RESTful API for mobile apps
3. **Real-time Updates**: WebSocket for live processing status
4. **Advanced Reporting**: Charts and analytics
5. **Export Formats**: CSV, JSON exports
6. **Email Notifications**: Send reports via email
